<?php

class StundenRechnungErstellenAction implements GetRequestHandler, PostRequestHandler, PostRequestValidator {
   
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
        $oRechnung = new StundenRechnung();
        
        $oRechnung->setGemeindeID($_POST['gemeindeid']);
        $oRechnung->setDatum($_POST['datum']);
        if($_POST['zahlungsziel'] == "") {
            $oRechnung->setZieldatum(null);
        } else {
            $oRechnung->setZieldatum($_POST['zahlungsziel']);
        }
        $oRechnung->setNummer($_POST['rechnungsnummer']);
        $oRechnung->setText1($_POST['bemerkung1']);
        $oRechnung->setText2($_POST['bemerkung2']);
        $oRechnung->setKaeuferReferenz($_POST['kaeuferreferenz']);
        $oRechnung->setAzubiLohn($_POST['azubi_lohn']);
        $oRechnung->setAzubiStd($_POST['azubi_std']);
        $oRechnung->setGeselleLohn($_POST['geselle_lohn']);
        $oRechnung->setGeselleStd($_POST['geselle_std']);
        $oRechnung->setMaterial((is_numeric($_POST['material']) ? $_POST['material'] : 0));
        $oRechnung->setFahrtkosten((is_numeric($_POST['fahrtkosten']) ? $_POST['fahrtkosten'] : 0));
        $oRechnung->errechneGesamtBetrag(true);
        $oRechnung->setMwStSatz(MWST_SATZ);
        $oRechnung->speichern(true);
        
        // Update der Rechnungsnummer
        $cs = new ConstantSetter();
        $rechnungsNummerOhneJahr = substr($_POST['rechnungsnummer'], 0, strpos($_POST['rechnungsnummer'], "/"));
        $cs->setPflegeRechnungsNummerNaechste($rechnungsNummerOhneJahr + 1);
        
        // Positionen speichern
        $iPosition = 1;
        foreach ($_POST as $key => $val) {
            // 'osition' ist richtig!
            if (strpos($key, "osition_") > 0) {
                $p = new RechnungsPosition();
                $p->setRechnungsID($oRechnung->getID());
                $p->setText($val);
                $p->setType(2);
                $p->setPosition($iPosition ++);
                $p->speichern();
            }
        }
        
        // Template öffnen
        // $tplRechnung = new StundenRechnungOutput("resources/vorlagen/rechnung_stunde", $oRechnung);
        $tplRechnung = new StundenRechnungOutput("resources/vorlagen/".RECHNUNG_PREFIX."rechnung_stunde", $oRechnung);
        $tplRechnung->erstellen();
        
        $speicherort = $tplRechnung->speichern();
        
        // Zur Rechnung weiterleiten
        $tplStatus = new Template("rechnung_status_zurueck.tpl");
        $tplStatus->replace("Ziel", $speicherort);
        $tplStatus->replace("Sekunden", 1);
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