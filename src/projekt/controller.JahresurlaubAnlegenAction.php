<?php

class JahresurlaubAnlegenAction implements GetRequestHandler, PostRequestHandler, PostRequestValidator
{

    private $mFehlerMeldung = "";

    /**
     *
     * {@inheritdoc}
     *
     * @see GetRequestHandler::validateGetRequest()
     */
    public function validateGetRequest(): bool
    {
        global $webUser;
        if (! $webUser->isAdmin()) {
            $this->mFehlerMeldung = "Keine Berechtigung";
            return false;
        }
        
        return true;
    }

    /**
     *
     * {@inheritdoc}
     *
     * @see GetRequestHandler::handleInvalidGet()
     */
    public function handleInvalidGet()
    {
        return new HTMLStatus($this->mFehlerMeldung, HTMLStatus::$STATUS_ERROR);
    }

    /**
     *
     * {@inheritdoc}
     *
     * @see GetRequestHandler::prepareGet()
     */
    public function prepareGet(): void
    {
    }

    /**
     *
     * {@inheritdoc}
     *
     * @see GetRequestHandler::executeGet()
     */
    public function executeGet()
    {
        global $webUser;
        $benutzer = $webUser->getBenutzer();
        $tpl = new Template("projekt_jahresurlaub_eingabe.tpl");
        $tpl->replace("Jahr", date("Y"));
        return $tpl;
    }

    /**
     *
     * {@inheritdoc}
     *
     * @see PostRequestHandler::preparePost()
     */
    public function preparePost(): void
    {
    }

    /**
     *
     * {@inheritdoc}
     *
     * @see PostRequestHandler::executePost()
     */
    public function executePost()
    {
        $c = BenutzerUtilities::getZeiterfassungsBenutzer();
        
        foreach ($c as $benutzer) {
            $urlaubsTage = $benutzer->getUrlaubsTage();
            $urlaubsTageInStunden = $urlaubsTage * 8;
            
            $alterUrlaub = UrlaubsUtilities::getLetzterUrlaubsEintrag($benutzer->getID());
            
            // Es gibt keinen alten Urlaubseintrag. Meistens bei kompletter Neu-Anlage.
            if($alterUrlaub == null) {
                $alterUrlaub = new Urlaub();
            }
            
            $urlaub = new Urlaub();
            $urlaub->setBenutzerId($benutzer->getID());
            $urlaub->setVerbleibend($urlaubsTageInStunden);
            
            // if -> Resturlaub soll uebernommmen werden.
            if(isset($_POST['resturlaub']) && $_POST['resturlaub'] == "on") {
                $urlaub->setResturlaub($alterUrlaub->getVerbleibend() + $alterUrlaub->getResturlaub());
            } else {
                $urlaub->setResturlaub(0);
            }
            
            $urlaub->setSumme($urlaub->getResturlaub() + $urlaub->getVerbleibend());
            
            $urlaub->setStatus(Urlaub::STATUS_ANGELEGT);
            $urlaub->setDatumVon($_POST['jahr'] . "-01-01");
            $urlaub->setDatumBis($_POST['jahr'] . "-12-31");
            $urlaub->setBemerkung("Neuer Urlaub für ".$_POST['jahr']);
            $urlaub->speichern(false);
        }
        
        $htmlStatus = new HTMLStatus("Jahresurlaub angelegt.");
        $htmlRedirect = new HTMLRedirect($htmlStatus->getOutput(), "index.php?page=6&do=115");
        return $htmlRedirect;
    }

    /**
     *
     * {@inheritdoc}
     *
     * @see PostRequestValidator::validatePostRequest()
     */
    public function validatePostRequest(): bool
    {
        return isset($_POST['jahr']) && strlen($_POST['jahr']) == 4;
    }

    /**
     *
     * {@inheritdoc}
     *
     * @see PostRequestValidator::handleInvalidPost()
     */
    public function handleInvalidPost()
    {
        $htmlStatus = new HTMLStatus("Leider ist etwas schief gegangen.");
        $htmlRedirect = new HTMLRedirect($htmlStatus->getOutput(), "index.php?page=6&do=115");
        return $htmlRedirect;
    }
}