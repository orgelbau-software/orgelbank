<?php

class RechnungLoeschenAction implements GetRequestHandler, PostRequestHandler, PostRequestValidator {
   
    /**
     * 
     * @var mixed
     */
    private $htmlStatus = null;

    #[Override]
    public function validatePostRequest(): bool
    {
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
        switch ($_POST['typid']) {
            case 1:
                $oRechnung = new PflegeRechnung($_POST['rid']);
                break;
            case 2:
                $oRechnung = new StundenRechnung($_POST['rid']);
                break;
            case 3:
                $oRechnung = new AbschlagsRechnung($_POST['rid']);
                break;
            case 4:
                $oRechnung = new EndRechnung($_POST['rid']);
                break;
            default:
                $oRechnung = null;
                break;
        }

        if($oRechnung != null) {
            $oRechnung->loeschen();
            $tpl = new HTMLRedirect("Die Rechnung wurde gelöscht", "index.php?page=5&do=89");
        } else {
            $tpl = new HTMLRedirect("Die Rechnung wurde nicht gelöscht", "index.php?page=5&do=89");
        }
        
        return $tpl;
    }
    
    #[Override]
    public function validateGetRequest(): bool
    {
        $retVal = true;
        if(!isset($_GET['id'])) {
            $this->htmlStatus = new HTMLStatus("Bitte Rechnung auswaehlen.", HTMLStatus::$STATUS_ERROR, false);
            $retVal = false;
        } else if(!isset($_GET['typid'])) {
            $this->htmlStatus = new HTMLStatus("Bitte RechnungsTyp auswaehlen.", HTMLStatus::$STATUS_ERROR, false);
            $retVal = false;
        } else {
            $retVal = true;
        }

        return $retVal;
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
    public function executeGet()    
    {
        // Nothing to do
        $tpl = new Template("rechnung_loeschen_dialog.tpl");
        $tpl->replace("RID", $_GET['id']);
        $tpl->replace("TypID", $_GET['typid']);

        return $tpl;
    }
}