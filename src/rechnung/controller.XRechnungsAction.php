<?php
use horstoeko\zugferd\ZugferdDocumentBuilder;
use horstoeko\zugferd\ZugferdProfiles;
use horstoeko\zugferd\codelists\ZugferdUnitCodes;

// for PDF generation
use horstoeko\zugferd\ZugferdDocumentReader;
use horstoeko\zugferd\ZugferdDocumentPdfMerger;
use horstoeko\zugferdvisualizer\ZugferdVisualizer;

class XRechnungsAction  implements GetRequestHandler
{

    /**
     * 
     * @var int
     */
    private $iRechnungsID;

    /**
     * 
     * @var mixed
     */
    private $iRechnungsTypID;

    /**
     * 
     * @var mixed
     */
    private $htmlStatus = null;

    public function __construct() {}


    public function validateGetRequest(): bool
    {
        if(! isset($_GET['id']) || intval($_GET['id']) <= 0) {
            $this->htmlStatus = new HTMLStatus("Keine Rechnungs-ID übergeben.", HTMLStatus::$STATUS_ERROR, false);
            //$tplStatus->anzeigen();
            return false;
        }

        if(! isset($_GET['typid']) || intval($_GET['typid']) <= 0) {
            $this->htmlStatus = new HTMLStatus("Keine Rechnungs-ID übergeben.", HTMLStatus::$STATUS_ERROR, false);
            //$tplStatus->anzeigen();
            return false;
        }

        $this->iRechnungsTypID = intval($_GET['typid']);

        return true;
    }

    public function handleInvalidGet()
    {
        $htmlStatus = new HTMLRedirect();
        $htmlStatus->setLink("index.php?page=1&do=1");
        return $htmlStatus;
    }

    public function prepareGet(): void
    {
        $this->iRechnungsID = intval($_GET['id']);
    }

    public function executeGet()
    {
        $tpl = new Template("rechnung_xrechnung_anzeige.tpl");

        if($this->iRechnungsTypID == PflegeRechnung::$TYPE_ID) {
            $rechnung = new PflegeRechnung($this->iRechnungsID);
        } else if($this->iRechnungsTypID == StundenRechnung::$TYPE_ID) {
            $rechnung = new StundenRechnung($this->iRechnungsID);
        } else {
           die("Nicht unterstützter Rechnungs-Typ: " . $this->iRechnungsTypID);
        }

        $rechnungsDatum = DateTime::createFromFormat("d.m.Y", $rechnung->getDatum(true));
        $gemeinde = new Gemeinde($rechnung->getGemeindeID());
        $gemeindeRechnungsAnschrift = $gemeinde->getRechnungAdresse();

        $mwstSatz = MWST_SATZ * 100;

        $unsereFirma = new Ansprechpartner(1);
        $unsereSteuerNummer = $unsereFirma->getAndere();
        $unsereUmsatzsteuerIdentifikationsnummer = ConstantLoader::getRechnungUmsatzsteuerID();
        $unsereSteuerNummer = "123/456/78901";
        $unsereIBAN = ConstantLoader::getRechnungIBAN();
        if($unsereIBAN == "") {
            die("Keine IBAN für die Firma hinterlegt.");
        }
        // Leerzeichen entfernen, da sonst die XRechnung nicht validiert wird
        $unsereIBAN = str_replace(" ", "", $unsereIBAN);

        $unserKontoinhaber = $unsereFirma->getAnzeigeName();

        // TODO
        $laenderCodeISO_3166_1_Alpha_2  = "DE";
        $waehrung = "EUR";
        $leitwegId = $gemeinde->getLeitwegID();
        $lieferantenNummer = ""; // Leer? Nummer pro Kunde?
        
        //$kundeAnsprechpartnerName = "Heinz Mueller";
        $kundeAnsprechpartnerEMail = $gemeinde->getRechnungsEmail();
        $kundeAnsprechpartnerAbteilung = $gemeinde->getRechnungsAbteilung();
        //$kundeAnsprechpartnerTelefon = "0173/7556922";
        //$kundeAnsprechpartnerFax = "0190/1990";
        
        
        $document = ZugferdDocumentBuilder::createNew(ZugferdProfiles::PROFILE_XRECHNUNG_3);

        // Allgemein Daten
        if($rechnung->getZieldatum(false) != "0000-00-00") {
            $zahlungsZielDatum = new DateTime($rechnung->getZieldatum(false));
            $document->addDocumentPaymentTerm("Zahlbar bis zum angeben Datum ohne Abzuege.", $zahlungsZielDatum);
        }
        
        $document->setDocumentInformation($rechnung->getNummer(), "380", $rechnungsDatum, $waehrung);
        $document->addDocumentPaymentMean(58, null, null, null, null, null, $unsereIBAN, $unserKontoinhaber, null, null);
        $document->setDocumentSupplyChainEvent($rechnungsDatum);

        // Verkaeufer - Wir
        $document->setDocumentSeller($unsereFirma->getAnzeigeName(), $lieferantenNummer);
        
        // CoPilot sagt, brauchen wir nicht: $document->addDocumentSellerTaxRegistration("FC", $unsereSteuerNummer);
        $document->addDocumentSellerTaxRegistration("VA", $unsereUmsatzsteuerIdentifikationsnummer);
        $document->setDocumentSellerAddress($unsereFirma->getAdresse()->getStrasse(), "", "", $unsereFirma->getAdresse()->getPlz(), $unsereFirma->getAdresse()->getOrt(), $laenderCodeISO_3166_1_Alpha_2);
        $document->setDocumentSellerContact($unsereFirma->getAnzeigeName(), "Buchhaltung", $unsereFirma->getTelefon(), $unsereFirma->getMobil(), $unsereFirma->getEmail());
        $document->setDocumentSellerCommunication('EM', $unsereFirma->getEmail());
        
        // Kaeufer - Kunde
        if($gemeinde->getRAnschrift() == "" || $gemeinde->getKundenNr() == "" || $gemeindeRechnungsAnschrift == null) {
            $tpl->replace("RechnungsInhalt", "Keine Rechnungsanschrift/Kdnr für die Gemeinde hinterlegt: " . $gemeinde->getKirche(). ", " . $gemeinde->getKircheAdresse()->getOrt());
            return $tpl;
        }
        $document->setDocumentBuyer($gemeinde->getRAnschrift(), $gemeinde->getKundenNr());
        if($rechnung->getKaeuferReferenz() == "") {
            die("keine Käuferreferenz für die Rechnung hinterlegt. Bitte in der Rechnung die Käuferreferenz eintragen.");
        }
        $document->setDocumentBuyerReference($rechnung->getKaeuferReferenz());
        
        $document->setDocumentBuyerAddress($gemeindeRechnungsAnschrift->getStrasse(), "", "", $gemeindeRechnungsAnschrift->getPlz(), $gemeindeRechnungsAnschrift->getOrt(), $laenderCodeISO_3166_1_Alpha_2);
        // CoPilot sagt, brauchen wir nicht
        //$document->setDocumentBuyerContact($kundeAnsprechpartnerName, $kundeAnsprechpartnerAbteilung, $kundeAnsprechpartnerTelefon, $kundeAnsprechpartnerFax, $kundeAnsprechpartnerEMail);
        if($kundeAnsprechpartnerEMail != "") {
            $document->setDocumentBuyerCommunication("EM", $kundeAnsprechpartnerEMail);
        }

        // Einleitungstext
        $document->addDocumentNote($rechnung->getText1() != "" ? $rechnung->getText1() : "Vielen Dank für Ihren Auftrag.");
        $document->addDocumentNote($rechnung->getText2() != "" ? $rechnung->getText2() : "");      

        // Positionen
        $col = RechnungsPositionUtilities::getRechnungsPositionen($rechnung->getID(), $rechnung->getType());
        $iPos = 1;
        $positionsBezeichnung = "";
        foreach ($col as $currentPos) {
            if($currentPos->getText() != "") {
                //$document->addNewPosition($iPos ++);
                //$document->setDocumentPositionNote($currentPos->getText());
                $positionsBezeichnung .= "Position " . $iPos . ": " . $currentPos->getText() . ", ";
                $iPos++;
            }
        }
        
        // Summen
        $nettobetrag = $rechnung->getNettoBetrag();
        $bruttobetrag = $rechnung->getBruttoBetrag();
        $mwst = $rechnung->getMwSt();
        $document->addDocumentTax("S", "VAT", $nettobetrag, $mwst, $mwstSatz);
        $document->setDocumentSummation($bruttobetrag, $bruttobetrag, $nettobetrag, 0.0, 0.0, $nettobetrag, $mwst, null, 0.0);

        // Dummy Position
        $document->addNewPosition(1);
        $document->setDocumentPositionProductDetails('Erbrachte Dienstleistung', $positionsBezeichnung, null);
        $document->setDocumentPositionQuantity(1, ZugferdUnitCodes::REC20_PIECE);
        $document->setDocumentPositionNetPrice($nettobetrag);
        $document->addDocumentPositionTax("S", "VAT", $mwstSatz);
        $document->setDocumentPositionLineSummation($nettobetrag);

        // Ausgabe
        //$tpl->replace("RechnungsInhalt", htmlspecialchars($document->getContent(), ENT_QUOTES | ENT_XML1, 'UTF-8'));
        //return $tpl;        

        $standardSortierung = ConstantLoader::getGemeindeListeStandardSortierung();
        if ($standardSortierung == "ort") {
            $kircheOderOrt = str_replace("/", "-", ($gemeinde->getKirche() != "" ? $gemeinde->getKirche() : "leer"));
        } else {
            $kircheOderOrt = str_replace("/", "-", ($gemeindeRechnungsAnschrift->getOrt() != "" ? $gemeindeRechnungsAnschrift->getOrt() : "leer"));
        }

        //$dateiname = $kircheOderOrt . "-" . $rechnung->getNummer() . ".xml";
//
        $xml = $document->getContent();
        //header('Content-Type: application/xml; charset=utf-8');
        //header("Content-Disposition: attachment; filename=".$dateiname);
        //header('Content-Length: ' . strlen($xml));
        //echo $xml;

        // 1. XRechnung einlesen
        $reader = ZugferdDocumentReader::readAndGuessFromContent($xml);

        $visualizer = new ZugferdVisualizer($reader);
        $visualizer->setTemplate(ROOTDIR . "/resources/vorlagen/rechnung_xrechnung_allgemein.tmpl");

        $pdf = $visualizer->renderPdf();

        // XML in PDF einbetten
        $merger = new ZugferdDocumentPdfMerger($xml, $pdf);

        $merger->setTitleTemplate('Rechnung %3$s');
        $merger->setSubjectTemplate('Rechnung %3$s vom %2$s, Nr. %1$s');

        $merger->generateDocument();

        // Fertiges PDF als String holen
        $pdfContent = $merger->downloadString();

        // Download ausgeben
        $dateiname = $kircheOderOrt . "-" . $rechnung->getNummer() . ".pdf";
        header('Content-Type: application/pdf');
        header("Content-Disposition: attachment; filename=".$dateiname);
        header('Content-Length: ' . strlen($pdfContent));
        header('Cache-Control: private, no-store');
        echo $pdfContent;

        return new Template("leer.tpl");
    }
}
