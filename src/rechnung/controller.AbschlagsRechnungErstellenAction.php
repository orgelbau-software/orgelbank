<?php

class AbschlagsRechnungErstellenAction implements GetRequestHandler, PostRequestHandler, PostRequestValidator {
   
    /**
     * 
     * @var mixed
     */
    private $htmlStatus = null;

    #[Override]
    public function validatePostRequest(): bool
    {
        if (! isset($_POST['gemeindeid'])) {
            $this->htmlStatus = new HTMLStatus("Bitte wählen Sie eine Gemeinde aus.", HTMLStatus::$STATUS_ERROR, false);
            return false;
        }
            
        return true;
    }

    #[Override]
    public function handleInvalidPost(): Template
    {
        return $this->htmlStatus;
    }
    #[Override]
    public function preparePost(): void
    {
        foreach ($_POST as $key => $val) {
            $_POST[$key] = addslashes(trim($val));
        }
    }

    #[Override]
    public function executePost()
    {                        
        $netto = WaehrungUtil::formatWaehrungToDB($_POST['gnetto']);
        if (isset($_POST['satz']) && $_POST['satz'] != "" && $_POST['satz'] != 0) {
            $satz = intval($_POST['satz']);
            $nettoBetrag = round($netto * ($satz / 100), 2);
        } else {
            $nettoBetrag = round($_POST['anetto'], 2);
        }
        
        $oRechnung = new AbschlagsRechnung();
        
        $oRechnung->setGemeindeID($_POST['gemeindeid']);
        $oRechnung->setANr($_POST['anr']);
        $oRechnung->setDatum($_POST['datum']);
        $oRechnung->setZieldatum($_POST['zahlungsziel']);
        $oRechnung->setNummer($_POST['rechnungsnummer']);
        $oRechnung->setTitel($_POST['titel']);
        $oRechnung->setEinleitung($_POST['einleitung']);
        $oRechnung->setNettoBetrag($nettoBetrag, true);
        $oRechnung->setGesamtNetto($netto, true);
        $oRechnung->setAbschlagSatz($_POST['satz']);
        $oRechnung->setMwStSatz(MWST_SATZ);
        
        $oRechnung->speichern(true);
        
        // Update der Rechnungsnummer
        $cs = new ConstantSetter();
        $rechnungsNummerOhneJahr = substr($_POST['rechnungsnummer'], 0, strpos($_POST['rechnungsnummer'], "/"));
        $cs->setAbschlagRechnungsNummerNaechste(intval($rechnungsNummerOhneJahr) + 1);
        
        // Template öffnen
        $tplRechnung = new AbschlagRechnungOutput("resources/vorlagen/".RECHNUNG_PREFIX."rechnung_abschlag", $oRechnung);
        $tplRechnung->erstellen();
        
        $speicherort = $tplRechnung->speichern();
        
        // Zur Rechnung weiterleiten
        $tplStatus = new HTMLRedirect("Die Rechnung wurde erstellt.", $speicherort);
        //$tplStatus->anzeigen();
        return $tplStatus;
    }
    
    #[Override]
    public function validateGetRequest(): bool
    {
        // Nothing to do
        return true;
    }

    #[Override]
    public function handleInvalidGet(): void
    {
        // Nothing to do
    }

    #[Override]
    public function prepareGet(): void
    {
        // Nothing to do
    }

    #[Override]
    public function executeGet(): void
    {
        // Nothing to do
    }
}