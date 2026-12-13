<?php

class RechnungReadOnlyRechnungAction  implements GetRequestHandler {
    
    /**
     * 
     * @var mixed
     */
    private $htmlStatus;

    #[Override]
    public function validateGetRequest(): bool
    {
        // Nothing to do
        if (! isset($_GET['typid'], $_GET['id'])) {
            $this->htmlStatus = new HTMLStatus("Falsche Parameter.", HTMLStatus::$STATUS_ERROR, false);
            return false;
        }
        return true;
    }

    #[Override]
    public function handleInvalidGet()
    {
        return $this->htmlStatus;
    }

    #[Override]
    public function prepareGet(): void
    {
        // Nothing to do
    }

    #[Override]
    public function executeGet()
    {
        $tplRechnung = null;
        $oRechnung = null;
        switch ($_GET['typid']) {
            case 1:
                
                $tplRechnung = new Template("rechnung_pflegerechnung.tpl");
                $oRechnung = new PflegeRechnung($_GET['id']);
                $o = new PflegeRechnungTemplateBuilder($tplRechnung, $oRechnung);
                $o->getTemplate()->replace("Betrag", $oRechnung->getNettoBetrag(false));
                $o->getTemplate()->replace("Fahrtkosten", $oRechnung->getFahrtkosten(false));
                if ($oRechnung->getPflegekosten() == "0.00") {
                    $o->getTemplate()->replace("Pflegebetrag", Rechnung::toWaehrung($oRechnung->getNettoBetrag() - $oRechnung->getFahrtkosten()));
                }
                $o->getTemplate()->replace("Pflegebetrag", $oRechnung->getPflegekosten(false));
                $o->getTemplate()->replace("MwSt", $oRechnung->getMwSt(false));
                $o->getTemplate()->replace("BruttoBetrag", $oRechnung->getBruttoBetrag(false));

                $o->getTemplate()->replace("Rechnungsdatum", $oRechnung->getDatum(false));
                $o->getTemplate()->replace("KaeuferReferenz", $oRechnung->getKaeuferReferenz());
                if($oRechnung->getZieldatum(false) != "0000-00-00" && $oRechnung->getZieldatum(false) != "1970-01-01") {
                    $o->getTemplate()->replace("Zahlungsziel", $oRechnung->getZieldatum(false));
                } else {
                    $o->getTemplate()->replace("Zahlungsziel", "");
                }
                
                $oLetzteRechnung = PflegeRechnungUtilities::getLetztePflegeRechnungVor($oRechnung->getGemeindeID(), $oRechnung->getDatum());
                if ($oLetzteRechnung == null) {
                    $o->getTemplate()->replace("LetztePflege", "");
                    $o->getTemplate()->replace("LetzteFahrt", "");
                    $o->getTemplate()->replace("LetzteNetto", "");
                    $o->getTemplate()->replace("LetzteMwSt", "");
                    $o->getTemplate()->replace("LetzteBrutto", "");
                } else {
                    $o->getTemplate()->replace("LetzteRechnung", $oLetzteRechnung->getDatum(true));
                    $o->getTemplate()->replace("LetztePflege", $oLetzteRechnung->getPflegekosten(false));
                    $o->getTemplate()->replace("LetzteFahrt", $oLetzteRechnung->getFahrtkosten());
                    $o->getTemplate()->replace("LetzteNetto", $oLetzteRechnung->getNettobetrag(false));
                    $o->getTemplate()->replace("LetzteMwSt", $oLetzteRechnung->getMwSt(false));
                    $o->getTemplate()->replace("LetzteBrutto", $oLetzteRechnung->getBruttoBetrag(false));
                }
                break;
            case 2:
                $tplRechnung = new Template("rechnung_stundenrechnung.tpl");
                $oRechnung = new StundenRechnung($_GET['id']);
                $o = new StundenRechnungTemplateBuilder($tplRechnung, $oRechnung);
                
                $o->getTemplate()->replace("AzubiStd", $oRechnung->getAzubiStd());
                $o->getTemplate()->replace("GeselleStd", $oRechnung->getGeselleStd());
                $o->getTemplate()->replace("GeselleLohn", $oRechnung->getGeselleLohn(false));
                $o->getTemplate()->replace("AzubiLohn", $oRechnung->getAzubiLohn(false));
                $o->getTemplate()->replace("Material", $oRechnung->getMaterial(false));
                $o->getTemplate()->replace("Fahrtkosten", $oRechnung->getFahrtkosten(false));
                $o->getTemplate()->replace("SummeAzubi", Rechnung::toWaehrung($oRechnung->getAzubiStd() * $oRechnung->getAzubiLohn()));
                $o->getTemplate()->replace("SummeGeselle", Rechnung::toWaehrung($oRechnung->getGeselleStd() * $oRechnung->getGeselleLohn()));
                $o->getTemplate()->replace("Betrag", $oRechnung->getNettoBetrag(false));

                $o->getTemplate()->replace("Rechnungsdatum", $oRechnung->getDatum(false));
                $o->getTemplate()->replace("KaeuferReferenz", $oRechnung->getKaeuferReferenz());
                if($oRechnung->getZieldatum(false) != "0000-00-00" && $oRechnung->getZieldatum(false) != "1970-01-01") {
                    $o->getTemplate()->replace("Zahlungsziel", $oRechnung->getZieldatum(false));
                } else {
                    $o->getTemplate()->replace("Zahlungsziel", "");
                }

                break;
            case 3:
                $tplRechnung = new Template("rechnung_abschlag.tpl");
                $oRechnung = new AbschlagsRechnung($_GET['id']);
                $o = new AbschlagRechnungTemplateBuilder($tplRechnung, $oRechnung);
                break;
            case 4:
                $tplRechnung = new Template("rechnung_endrechnung.tpl");
                $oRechnung = new EndRechnung($_GET['id']);
                $o = new EndRechnungTemplateBuilder($tplRechnung, $oRechnung);
                
                $r = AbschlagrechnungUtilities::getAbschlagsRechnungenFuerEndRechnung($oRechnung->getID());
                $k = new Template("rechnung_end_ajax_kopf.tpl");
                $t = new Template("rechnung_end_ajax_ds.tpl");
                $s = $k->forceOutput();
                if ($r->getSize() >= 0) {
                    foreach ($r as $oAbschlagsRechnung) {
                        $t->replace("ABezeichnung", $oAbschlagsRechnung->getANr() . ". Abschlag");
                        $t->replace("ANr", $oAbschlagsRechnung->getID());
                        $t->replace("NettoGesamtFormatiert", $oAbschlagsRechnung->getGesamtNetto(true));
                        $t->replace("BruttoGesamtFormatiert", $oAbschlagsRechnung->getGesamtBrutto(true));
                        $t->replace("NettoBetragFormatiert", $oAbschlagsRechnung->getNettoBetrag(true));
                        $t->replace("BruttoBetragFormatiert", $oAbschlagsRechnung->getBruttoBetrag(true));
                        $t->replace("NettoBetragUnformatted", $oAbschlagsRechnung->getNettoBetrag());
                        $t->replace("NettoGesamtUnformatted", $oAbschlagsRechnung->getBruttoBetrag());
                        $t->replace("ADatum", $oAbschlagsRechnung->getDatum(true));
                        $t->replace("disabled", "disabled");
                        $t->replace("checked", Constant::$HTML_CHECKED_CHECKED);
                        $s .= $t->getOutputAndRestore();
                    }
                }
                $tplRechnung->replace("Rechnungen", $s);
                break;
            default:
                die("Fehler fuer Typ " . $_GET['typid']);
                break;
        }
        
        $colPositionen = RechnungsPositionUtilities::getRechnungsPositionen($oRechnung->getID(), $oRechnung->getType());
        if ($colPositionen->getSize() > 0) {
            $iPosCounter = 1;
            foreach ($colPositionen as $currentPos) {
                $o->getTemplate()->replace("Standardposition" . $iPosCounter ++, stripslashes($currentPos->getText()));
            }
        }
        $o->getTemplate()->replace("RechnungsKopf", RechnungUtilities::baueRechnungsAuswahlKopf($oRechnung)->getOutput());
        $o->getTemplate()->replace("disableForm", "disabled");
        $o->getTemplate()->replace("SubmitValue", "Rechnung erstellen (nicht verf&uuml;gbar)");
        $o->getTemplate()->replace("KopfzeilenZusatz", "(Anzeigemodus)");
        $o->getTemplate()->replace("KaeuferReferenz", $oRechnung->getKaeuferReferenz());
        $o->getTemplate()->plainReplace("<!--datePicker-->", ""); // Datumspicker disablen
        $o->getTemplate()->plainReplace("/<!--Rechnungsjahr-->", "");
        
        $o->erstellen();
        //$o->anzeigen();
        return $o;
    }
}