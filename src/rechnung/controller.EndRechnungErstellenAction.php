<?php

class EndRechnungErstellenAction implements GetRequestHandler, PostRequestHandler, PostRequestValidator {
   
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
        $a = array();
        
        foreach ($_POST as $key => $val) {
            $_POST[$key] = addslashes(trim($val));
            if ($key == $val) {
                $a[] = $val;
            }
        }
        
        $oRechnung = new EndRechnung();
        
        $oRechnung->setGemeindeID($_POST['gemeindeid']);
        $oRechnung->setDatum($_POST['datum']);
        $oRechnung->setZieldatum($_POST['zahlungsziel']);
        $oRechnung->setNummer($_POST['rechnungsnummer']);
        $oRechnung->setTitel($_POST['titel']);
        $oRechnung->setText($_POST['text']);
        $oRechnung->setNettoBetrag($_POST['rnetto'], true);
        $oRechnung->setGesamtNetto($_POST['gnetto'], true);
        
        $oRechnung->speichern(true);
        Log::debug("RechnungID = " . $oRechnung->getID());
        
        foreach ($a as $aID) {
            AbschlagrechnungUtilities::updateAbschlagsRechnungWithEndRechnungId($aID, $oRechnung->getID());
        }
        
        // Template öffnen
        $tplRechnung = new EndRechnungOutput("resources/vorlagen/".RECHNUNG_PREFIX."rechnung_end", $oRechnung);
        $tplRechnung->erstellen();
        
        $speicherort = $tplRechnung->speichern();
        
        // Zur Rechnung weiterleiten
        $htmlStatus = new HTMLRedirect("", $speicherort, 1);
        //$htmlStatus->anzeigen();
        return $htmlStatus;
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