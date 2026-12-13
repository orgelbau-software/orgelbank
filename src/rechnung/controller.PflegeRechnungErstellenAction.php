<?php

class PflegeRechnungErstellenAction  implements GetRequestHandler, PostRequestHandler, PostRequestValidator {
   
    /**
     * 
     * @var mixed
     */
    private $htmlStatus = null;

    #[Override]
    public function validatePostRequest(): bool
    {
        if (! isset($_POST['gemeindeid']) || intval($_POST['gemeindeid']) <= 0) {
            $this->htmlStatus = new HTMLStatus("Bitte wählen Sie eine Gemeinde aus.", HTMLStatus::$STATUS_ERROR, false);
            //$tplStatus->anzeigen();
            return false;
        }        
        
        if($_POST['pflegebetrag'] == "") {
            $this->htmlStatus = new HTMLStatus("Bitte geben Sie zuerst einen Rechnungsbetrag ein.", HTMLStatus::$STATUS_ERROR, false);
            //$tplStatus->anzeigen();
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
        $fahrtkosten = doubleval($_POST['fahrtkosten']);
        
        $oRechnung = new PflegeRechnung();
        $oRechnung->setGemeindeID($_POST['gemeindeid']);
        $oRechnung->setDatum($_POST['datum']);
        if($_POST['zahlungsziel'] == "") {
            $oRechnung->setZieldatum(null);
        } else {
            $oRechnung->setZieldatum($_POST['zahlungsziel']);
        }
        $oRechnung->setKaeuferReferenz($_POST['kaeuferreferenz']);
        $oRechnung->setNummer($_POST['rechnungsnummer']);
        $oRechnung->setText1($_POST['bemerkung1']);
        $oRechnung->setText2($_POST['bemerkung2']);
        $oRechnung->setFahrtkosten($fahrtkosten);
        $oRechnung->setPflegekosten($_POST['pflegebetrag']);
        $oRechnung->errechneGesamtBetrag(true);
        $oRechnung->setMwStSatz(MWST_SATZ);
        $oRechnung->speichern(true);
        
        // Update der Rechnungsnummer
        $cs = new ConstantSetter();
        $rechnungsNummerOhneJahr = substr($_POST['rechnungsnummer'], 0, strpos($_POST['rechnungsnummer'], "/"));
        $cs->setPflegeRechnungsNummerNaechste($rechnungsNummerOhneJahr + 1);
        
        // Rechnungspositionen speichern
        // Positionen speichern
        $iPosition = 1;
        foreach ($_POST as $key => $val) {
            // 'osition' ist richtig!
            if (strpos($key, "osition_") > 0) {
                $p = new RechnungsPosition();
                $p->setRechnungsID($oRechnung->getID());
                $p->setType(1);
                $p->setText($val);
                $p->setPosition($iPosition ++);
                $p->speichern();
            }
        }
        
        // Template öffnen
        // $tplRechnung = new PflegeRechnungOutput("resources/vorlagen/rechnung_pflege", $oRechnung);
        $tplRechnung = new PflegeRechnungOutput("resources/vorlagen/".RECHNUNG_PREFIX."rechnung_pflege", $oRechnung);
        $tplRechnung->erstellen();
        $neuerSpeicherort = $tplRechnung->speichern();
        
        // Zur Rechnung weiterleiten
        $tplStatus = new HTMLRedirect("Rechnung wurde erstellt.", $neuerSpeicherort);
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