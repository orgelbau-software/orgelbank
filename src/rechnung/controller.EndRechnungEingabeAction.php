<?php

class EndRechnungEingabeAction implements GetRequestHandler {
    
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
        $tplRechnung = new Template("rechnung_endrechnung.tpl");
        
        $t = RechnungUtilities::baueRechnungsAuswahlKopf();
        $t->plainReplace("doAdresse()", "doAbschlag()");
        
        $tplRechnung->replace("RechnungsKopf", $t->getOutput());
        $tplRechnung->replace("disableForm", "");
        $tplRechnung->replace("SubmitValue", "Rechnung erstellen");
        $tplRechnung->replace("KopfzeilenZusatz", "");
        $tplRechnung->replace("MwStSatz", MWST_SATZ * 100);
        $tplRechnung->replace("KaeuferReferenz", "");

        $k = new Template("rechnung_end_ajax_kopf.tpl");
        $t = new Template("rechnung_end_ajax_ds.tpl");
        $f = new Template("rechnung_end_ajax_keine.tpl");
        $s = "";
        
        if (isset($_GET['gid'])) {
            $g = new Gemeinde($_GET['gid']);
            $r = AbschlagrechnungUtilities::getGemeindeAbschlagsRechnungen($g->getID(), " ORDER BY ra_datum ASC");
            $s = $k->forceOutput();
            if ($r->getSize() >= 0) {
                foreach ($r as $oAbschlagsRechnung) {
                    $t->replace("ABezeichnung", $oAbschlagsRechnung->getANr() . ". Abschlag");
                    $t->replace("ANr", $oAbschlagsRechnung->getID());
                    $t->replace("NettoGesamt", $oAbschlagsRechnung->getGesamtNetto(true));
                    $t->replace("BruttoGesamt", $oAbschlagsRechnung->getGesamtBrutto(true));
                    $t->replace("NettoBetrag", $oAbschlagsRechnung->getNettoBetrag(true));
                    $t->replace("BruttoBetrag", $oAbschlagsRechnung->getBruttoBetrag(true));
                    $t->replace("NettoBetragUnformatted", $oAbschlagsRechnung->getNettoBetrag());
                    $t->replace("NettoGesamtUnformatted", $oAbschlagsRechnung->getBruttoBetrag());
                    $t->replace("ADatum", $oAbschlagsRechnung->getDatum(true));
                    $t->replace("disabled", "");
                    $t->replace("checked", "");
                    $s .= $t->getOutputAndRestore();
                }
            }
        } else {
            $s .= $k->forceOutput();
            $s .= $f->forceOutput();
        }
        
        $tplRechnung->replace("Rechnungen", $s);
        $tplRechnung->replace("Einleitung", "");
        $tplRechnung->replace("NettoBetrag", "");
        $tplRechnung->replace("MwSt", "");
        $tplRechnung->replace("GesamtMwSt", "");
        $tplRechnung->replace("GesamtNetto", "");
        $tplRechnung->replace("GesamtBrutto", "");
        $tplRechnung->replace("AbschlaegeBisher", "");
        $tplRechnung->replace("BruttoBetrag", "");
        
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