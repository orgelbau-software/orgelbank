<?php

class RechnungVerbuchenAction implements PostRequestHandler, PostRequestValidator {
   
    /**
     * 
     * @var mixed
     */
    private $htmlStatus = null;

    #[Override]
    public function preparePost(): void
    {
        throw new \Exception('Not implemented');
    }

    #[Override]
    public function validatePostRequest(): bool
    {
        if (! $_POST || ! isset($_POST['id'], $_POST['typid'], $_POST['betrag'], $_POST['datum'], $_POST['anmerkung']) || intval($_POST['betrag']) == 0) {
            $this->htmlStatus = new HTMLStatus("Falsche Parameter.", HTMLStatus::$STATUS_ERROR, false);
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
    public function executePost()
    {        
        $_POST['betrag'] = WaehrungUtil::formatWaehrungToDB($_POST['betrag']);
        $_POST['datum'] = date("Y-m-d", strtotime($_POST['datum']));
        
        switch ($_POST['typid']) {
            case 1:
                $oRechnung = new PflegeRechnung($_POST['id']);
                break;
            case 2:
                $oRechnung = new StundenRechnung($_POST['id']);
                break;
            case 3:
                $oRechnung = new AbschlagsRechnung($_POST['id']);
                break;
            case 4:
                $oRechnung = new EndRechnung($_POST['id']);
                break;
            default:
                throw new IllegalArgumentException("invalid typid for bill: " . $_POST['typid'], 0);
        }
        $oRechnung->setEingangsAnmerkung(addslashes($_POST['anmerkung']));
        $oRechnung->setEingangsDatum($_POST['datum']);
        $oRechnung->setEingangsBetrag($_POST['betrag']);
        $oRechnung->speichern(false);
        
        $oRechnung = RechnungViewUtilities::getRechnungByIdAndType($oRechnung->getID(), $_POST['typid']);
        $oRechnung = $oRechnung[0];
        $tpl = new Template("rechnung_liste_ds.tpl");
        $tpl->replace("RechnungsNr", $oRechnung->getNummer());
        $tpl->replace("Typ", $oRechnung->getRechnungsTyp());
        $tpl->replace("TypID", $oRechnung->getRechnungsTypId());
        $tpl->replace("RID", $oRechnung->getId());
        $tpl->replace("Typ", $oRechnung->getRechnungsTyp());
        $tpl->replace("Datum", $oRechnung->getDatum(true));
        $tpl->replace("Gemeinde", $oRechnung->getGemeindeName());
        $tpl->replace("Netto", $oRechnung->getNettoBetrag(true));
        $tpl->replace("Brutto", $oRechnung->getBruttoBetrag(true));
        $tpl->replace("JSRechnungsID", $oRechnung->getRechnungsTypId() . "_" . $oRechnung->getId());
        $tpl->replace("EingangsBetrag", $oRechnung->getEingangsBetrag(true));
        $tpl->replace("EingangsAnmerkung", $oRechnung->getEingangsAnmerkung());
        $tpl->replace("CSS", $_POST['css']);
        
        if ($oRechnung->getEingangsDatum() != "0000-00-00") {
            $tpl->replace("EingangsDatum", $oRechnung->getEingangsDatum(true));
            if ($oRechnung->getEingangsBetrag() < $oRechnung->getBruttoBetrag()) {
                $tpl->replace("IconImageName", "gem_cancel_1.png");
            } elseif ($oRechnung->getEingangsBetrag() > $oRechnung->getBruttoBetrag()) {
                $tpl->replace("IconImageName", "gem_remove.png");
            }
            $tpl->replace("IconImageName", "gem_okay.png");
        }
        $tpl->replace("IconImageName", "sprocket_light.png");
        $tpl->replace("EingangsDatum", date("d.m.Y"));
        
        $tpl->plainReplace("<tr id=\"" . $oRechnung->getRechnungsTypId() . "_" . $oRechnung->getId() . "\">", "");
        $tpl->plainReplace("</tr>", "");
        return $tpl;
    }
    
}