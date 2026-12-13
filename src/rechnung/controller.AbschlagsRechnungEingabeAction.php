<?php

class AbschlagsRechnungEingabeAction implements GetRequestHandler {
    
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
       $tplRechnung = new Template("rechnung_abschlag.tpl");
        $tplRechnung->replace("RechnungsKopf", RechnungUtilities::baueRechnungsAuswahlKopf()->getOutput());
        $tplRechnung->plainReplace("doAdresse()", "ajaxLoadAbschlagsrechnungenForNewAbschlag()");
        
        $tplRechnung->replace("disableForm", "");
        $tplRechnung->replace("SubmitValue", "Rechnung erstellen");
        $tplRechnung->replace("KopfzeilenZusatz", "");
        $tplRechnung->replace("MwStSatz", MWST_SATZ * 100);
        
        $tplRechnung->replace("Titel", "");
        $tplRechnung->replace("GesamtNetto", "");
        $tplRechnung->replace("GesamtMwSt", "");
        $tplRechnung->replace("GesamtSumme", "");
        $tplRechnung->replace("AbschlagSatz", "");
        $tplRechnung->replace("AbschlagNetto", "");
        $tplRechnung->replace("AbschlagMwSt", "");
        $tplRechnung->replace("AbschlagSumme", "");
        
        $tplRechnung->replace("Abschlag1Text", str_replace("\r\n", "\\r\\n", ConstantLoader::getRechnungAbschlag1Text()));
        $tplRechnung->replace("Abschlag2Text", str_replace("\r\n", "\\r\\n", ConstantLoader::getRechnungAbschlag2Text()));
        $tplRechnung->replace("Abschlag3Text", str_replace("\r\n", "\\r\\n", ConstantLoader::getRechnungAbschlag3Text()));
        $tplRechnung->replace("Abschlag1Prozent", ConstantLoader::getRechnungAbschlag1Prozent());
        $tplRechnung->replace("Abschlag2Prozent", ConstantLoader::getRechnungAbschlag2Prozent());
        $tplRechnung->replace("Abschlag3Prozent", ConstantLoader::getRechnungAbschlag3Prozent());
        
        $tplRechnung->replace("StandardZahlungsziel", ConstantLoader::getStandardZahlungsziel());
        $tplRechnung->replace("KaeuferReferenz", "");

        $t = new BufferedTemplate("rechnung_abschlag_ajax_ds.tpl");
        $t->addToBuffer(new Template("rechnung_abschlag_ajax_kopf.tpl"));
        $s = $t->getOutput();
        
        if (isset($_GET['gid'])) {
            $oGemeinde = new Gemeinde($_GET['gid']);
            $tplRechnung->replace("GID", $oGemeinde->getID());
            $tplRechnung->replace("GemeindeBezeichnung", $oGemeinde->getKirche());
            
            $r = AbschlagrechnungUtilities::getAbschlagsRechnungenOhneEndRechnung($oGemeinde->getID(), " ORDER BY ra_datum ASC");
            if ($r->getSize() >= 0) {
                foreach ($r as $oAbschlagsRechnung) {
                    $t->replace("ABezeichnung", $oAbschlagsRechnung->getANr() . ". Abschlag");
                    $t->replace("ANr", $oAbschlagsRechnung->getID());
                    $t->replace("NettoGesamt", $oAbschlagsRechnung->getGesamtNetto(true));
                    $t->replace("BruttoGesamt", $oAbschlagsRechnung->getGesamtBrutto(true));
                    $t->replace("NettoBetrag", $oAbschlagsRechnung->getNettoBetrag(true));
                    $t->replace("BruttoBetrag", $oAbschlagsRechnung->getBruttoBetrag(true));
                    $t->replace("ADatum", $oAbschlagsRechnung->getDatum(true));
                    $t->next();
                }
            }
            $s = $t->getOutput();
        } else {
            $f = new Template("rechnung_abschlag_ajax_keine.tpl");
            $s .= $f->forceOutput();
        }
        $tplRechnung->replace("Rechnungen", $s);
        $tplRechnung->replace("GID", 0);
        $tplRechnung->replace("Einleitung", "");
        
        // Rechnungsdatum & Zahlungsziel
        $tplRechnung->replace("Rechnungsdatum", date("Y-m-d"));
        $iZahlungsZiel = ConstantLoader::getStandardZahlungsziel();
        $tplRechnung->replace("Rechnungsdatum", date("Y-m-d"));
        if($iZahlungsZiel > 0) {
            $tplRechnung->replace("Zahlungsziel", date("Y-m-d", strtotime("+" . $iZahlungsZiel . " day")));
        } else {
            $tplRechnung->replace("Zahlungsziel", "");
        }
        
        // Rechnungsnummer
        $tplRechnung->replace("Rechnungsjahr", date("y"));
        
        $tplRechnung->replace("Rechnungsnummer", ConstantLoader::getAbschlagRechnungsNummerNaechste());
        
        // Rechnung ausgeben
        return $tplRechnung;
    }
}