<?php

class StundenRechnungEingabeAction  implements GetRequestHandler {
    
    #[Override]
    public function validateGetRequest(): bool
    {
        // Nothing to do
        return true;
    }

    #[Override]
    public function handleInvalidGet()
    {
        // Nothing to do
    }

    #[Override]
    public function prepareGet(): void
    {
        // Nothing to do
    }

    #[Override]
    public function executeGet()
    {
        $tplRechnung = new Template("rechnung_stundenrechnung.tpl");
        $tplRechnung->replace("RechnungsKopf", RechnungUtilities::baueRechnungsAuswahlKopf()->getOutput());
        $tplRechnung->replace("disableForm", "");
        $tplRechnung->replace("SubmitValue", "Rechnung erstellen");
        $tplRechnung->replace("KopfzeilenZusatz", "");
        
        $tplRechnung->replace("AzubiStd", "");
        $tplRechnung->replace("GeselleStd", "");
        $tplRechnung->replace("GeselleLohn", "");
        $tplRechnung->replace("AzubiLohn", "");
        $tplRechnung->replace("Material", "");
        $tplRechnung->replace("Fahrtkosten", "");
        $tplRechnung->replace("SummeAzubi", "");
        $tplRechnung->replace("SummeGeselle", "");
        $tplRechnung->replace("Betrag", "");
        $tplRechnung->replace("MwStSatz", MWST_SATZ * 100);
        $tplRechnung->replace("StandardZahlungsziel", ConstantLoader::getStandardZahlungsziel());
        
        if (isset($_GET['gid'])) {
            $oGemeinde = new Gemeinde($_GET['gid']);
            $r = StundenrechnungUtilities::getLetzeGemeindeRechnung($oGemeinde->getID());
            if ($r != null) {
                if ($r->getFahrtkosten() == "") {
                    $tplRechnung->replace("LetzterRechnungsbetrag", $r->getNettoBetrag() . " Euro (Brutto)");
                    $tplRechnung->replace("LetzteFahrtkosten", "-,-- Euro");
                }
                $tplRechnung->replace("LetzterRechnungsbetrag", $r->getNettoBetrag() . " Euro (Netto)");
                $tplRechnung->replace("LetzteFahrtkosten", $r->getFahrtkosten() . " Euro");
            }
            $tplRechnung->replace("GID", $oGemeinde->getID());
            $tplRechnung->replace("GemeindeBezeichnung", $oGemeinde->getKirche());

            if($oGemeinde->getLeitwegID() != "") {
                $referenz = $oGemeinde->getLeitwegID();
            } else if($oGemeinde->getKundenNr() != "") {
                $referenz = $oGemeinde->getKundenNr();
            } else {
                $referenz = "";
            }
            $tplRechnung->replace("KaeuferReferenz", $referenz);
        }
        
        $tplRechnung->replace("GID", 0);
        $tplRechnung->replace("GemeindeBezeichnung", "GEMEINDE");
        
        $tplRechnung->replace("Bemerkung1", "");
        $tplRechnung->replace("Bemerkung2", ConstantLoader::getStundenRechnungSchlusstext());
        
        // Rechnungsdatum & Zahlungsziel
        $tplRechnung->replace("Rechnungsdatum", date("Y-m-d"));
        $iZahlungsZiel = ConstantLoader::getStandardZahlungsziel();
        if($iZahlungsZiel > 0) {
            $tplRechnung->replace("Zahlungsziel", date("Y-m-d", strtotime("+" . $iZahlungsZiel . " day")));
        } else {
            $tplRechnung->replace("Zahlungsziel", "");
        }
        
        // Rechnungsnummer
        $tplRechnung->replace("Rechnungsjahr", date("y"));
        
        $tplRechnung->replace("Rechnungsnummer", ConstantLoader::getPflegeRechnungsNummerNaechste());
        $tplRechnung->replace("KaeuferReferenz", "");
        
        // Positionen
        $tplRechnung->replace("Standardposition1", ConstantLoader::getStandardStundenrechnungPos1());
        $tplRechnung->replace("Standardposition2", ConstantLoader::getStandardStundenrechnungPos2());
        $tplRechnung->replace("Standardposition3", ConstantLoader::getStandardStundenrechnungPos3());
        $tplRechnung->replace("Standardposition4", ConstantLoader::getStandardStundenrechnungPos4());
        $tplRechnung->replace("Standardposition5", ConstantLoader::getStandardStundenrechnungPos5());
        $tplRechnung->replace("Standardposition6", ConstantLoader::getStandardStundenrechnungPos6());
        $tplRechnung->replace("Standardposition7", ConstantLoader::getStandardStundenrechnungPos7());
        $tplRechnung->replace("Standardposition8", ConstantLoader::getStandardStundenrechnungPos8());
        $tplRechnung->replace("Standardposition9", ConstantLoader::getStandardStundenrechnungPos9());
        $tplRechnung->replace("Standardposition10", ConstantLoader::getStandardStundenrechnungPos10());
        
        return $tplRechnung;
    }
}