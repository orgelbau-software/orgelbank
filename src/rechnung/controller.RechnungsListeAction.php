<?php

class RechnungsListeAction implements GetRequestHandler, PostRequestHandler
{
    #[Override]
    public function validateGetRequest(): bool
    {
        return true;
    }

    #[Override]
    public function handleInvalidGet()
    {
        throw new \Exception('Not implemented');
    }

    #[Override]
    public function prepareGet(): void
    {
        // nichts zu tun
    }

    #[Override]
    public function executeGet()
    {
        $tplRechnungen = new Template("rechnung_liste.tpl");
        $tplRechnungsDS = new BufferedTemplate("rechnung_liste_ds.tpl", "CSS", "td1", "td2");
        $rechnungsTypen = array(
            0,
            1,
            2,
            3,
            4
        );
        $strWhere = " WHERE ";
        $selectedVon = null;
        $selectedBis = null;
        $selectedBetrag = null;
        $summe = 0;
        $bruttoSumme = 0;
        
        $standardSortierung = ConstantLoader::getGemeindeListeStandardSortierung();
        if ($standardSortierung == "ort") {
            $tplRechnungen->replace("GemeindeOderOrt", "Ort");
        } else {
            $tplRechnungen->replace("GemeindeOderOrt", "Gemeinde");
        }

        // POST Handling
        if ($_POST && $_POST['submit'] != "Zurücksetzen") {
            if ($_POST['typ'] != 0) {
                $strWhere .= "r_typid = " . intval($_POST['typ']);
                $tplRechnungen->replace("selected" . $_POST['typ'], Constant::$HTML_SELECTED_SELECTED);
            } else {
                $strWhere .= "r_typid <> 0";
            }
            
            if (isset($_POST['von'])) {
                $strWhere .= " AND r_datum >= '" . $_POST['von'] . "'";
                $selectedVon = $_POST['von'];
            }
            
            if (isset($_POST['bis'])) {
                $strWhere .= " AND r_datum <= '" . $_POST['bis'] . "'";
                $selectedBis = $_POST['bis'];
            }
            
            if (isset($_POST['maxbetrag'])) {
                $strWhere .= " AND r_bruttobetrag <= " . $_POST['maxbetrag'];
                $selectedBetrag = $_POST['maxbetrag'];
            }
        } else {
            if (date("m") <= 2) {
                $selectedBis = date("Y") . "-02-31";
                $selectedVon = (date("Y") - 1) . "-01-01";
            } else {
                $selectedBis = date("Y") . "-12-31";
                $selectedVon = date("Y") . "-01-01";
            }
            $strWhere = " WHERE r_datum >=  '" . $selectedVon . "' AND r_datum <='" . $selectedBis . "'";
        }
        
        // GET Handling Start
        $handler = new RechnungsListeRequestHandler();
        $handledRequest = $handler->prepareRequest();
        
        // $strWhere .= " ORDER BY r_datum DESC";
        $strWhere .= $handledRequest['RESULT'];
        
        $tplRechnungen->replace("Dir", $handledRequest->getValueOf("TPLDIR"));
        $tplRechnungen->replace("Order", $handledRequest->getValueOf("TPLORDER"));
        
        // GET Handling End
        
        $cRechnungsListe = RechnungViewUtilities::getFilteredRechnung($strWhere);
        
        // Inhalt der Datums Einschränkungen
        $cVonDaten = new DatabaseStorageObjektCollection();
        $cBisDaten = new DatabaseStorageObjektCollection();
        $cAlleRechnungsDaten = RechnungViewUtilities::getRechnungsDatumListAsArray();
        $tmpVonDaten = NULL;
        $tmpBisDaten = NULL;
        $bErsterDatensatz = true;
        $bUpdateVonDatensatz = true;
        $cacheLast = array(
            "0",
            "0"
        );
        
        foreach ($cAlleRechnungsDaten as $oRechnungsDatum) {
            $x = date("m/Y", strtotime($oRechnungsDatum['datum']));
            if ($cacheLast[0] != $x) {
                $tmpVonDaten = new OptionvalueObjekt();
                $tmpVonDaten->setID(date("Y-m", strtotime($oRechnungsDatum['datum'])) . "-01");
                $tmpVonDaten->setName($x);
                $cVonDaten->add($tmpVonDaten);
                
                $tmpBisDaten = new OptionvalueObjekt();
                $tmpBisDaten->setID(date("Y-m", strtotime($oRechnungsDatum['datum'])) . "-31");
                $tmpBisDaten->setName($x);
                $cBisDaten->add($tmpBisDaten);
                
                // Fuer die Statistik
                if ($selectedBis == "" && $bErsterDatensatz) {
                    $selectedBis = $tmpBisDaten->getID();
                    $bErsterDatensatz = false;
                }
                
                if ($bUpdateVonDatensatz && strtotime($tmpVonDaten->getID()) < strtotime($selectedVon)) {
                    $selectedVon = $cacheLast[1];
                    $bUpdateVonDatensatz = false;
                }
                
                // merken...
                $cacheLast = array($x, $tmpVonDaten->getID());
            }
        }
        
        // Inhalt für maximalen Betrag
        $cBetrag = new DatabaseStorageObjektCollection();
        $tmp = new OptionvalueObjekt();
        $tmp->setID(10000000);
        $tmp->setName("ohne Begrenzung");
        $cBetrag->add($tmp);
        for ($i = 100; $i <= 2000; $i += 100) {
            $tmp = new OptionvalueObjekt();
            $tmp->setID($i);
            $tmp->setName("bis " . $i . " Euro");
            $cBetrag->add($tmp);
        }
        
        // Rechnungsselektierung aufräumen
        foreach ($rechnungsTypen as $i) {
            $tplRechnungen->replace("selected" . $i, "");
        }
        
        // Selectboxen im Template füllen
        $selectVon = new HTMLSelect($cVonDaten, "getName", $selectedVon);
        $selectBis = new HTMLSelect($cBisDaten, "getName", $selectedBis);
        $selectBetrag = new HTMLSelect($cBetrag, "getName", $selectedBetrag);
        
        $tplRechnungen->replace("Von", $selectVon->getOutput());
        $tplRechnungen->replace("Bis", $selectBis->getOutput());
        $tplRechnungen->replace("MaxBetrag", $selectBetrag->getOutput());
        
        // Ausgabe der Datensätze
        if ($cRechnungsListe->getSize() > 0) {
            $tplRechnungen->replace("disabled", "");
            foreach ($cRechnungsListe as $oRechnung) {
                $tplRechnungsDS->replace("RechnungsNr", $oRechnung->getNummer());
                $tplRechnungsDS->replace("Typ", $oRechnung->getRechnungsTyp());
                $tplRechnungsDS->replace("TypID", $oRechnung->getRechnungsTypId());
                $tplRechnungsDS->replace("RID", $oRechnung->getId());
                $tplRechnungsDS->replace("Typ", $oRechnung->getRechnungsTyp());
                $tplRechnungsDS->replace("Datum", $oRechnung->getDatum(true));
                
                $standardSortierung = ConstantLoader::getGemeindeListeStandardSortierung();
                if ($standardSortierung == "ort") {
                    $tplRechnungsDS->replace("GemeindeOderOrt", $oRechnung->getGemeindeOrt());
                } else {
                    $tplRechnungsDS->replace("GemeindeOderOrt", $oRechnung->getGemeindeName());
                }
            
                $tplRechnungsDS->replace("Netto", $oRechnung->getNettoBetrag(true));
                $tplRechnungsDS->replace("Brutto", $oRechnung->getBruttoBetrag(true));
                $tplRechnungsDS->replace("JSRechnungsID", $oRechnung->getRechnungsTypId() . "_" . $oRechnung->getId());
                $tplRechnungsDS->replace("EingangsAnmerkung", $oRechnung->getEingangsAnmerkung());
                
                if ($oRechnung->getEingangsDatum() != "0000-00-00") {
                    $tplRechnungsDS->replace("EingangsDatum", $oRechnung->getEingangsDatum(true));
                    $tplRechnungsDS->replace("EingangsBetrag", $oRechnung->getEingangsBetrag(true));
                    if ($oRechnung->getEingangsBetrag() < $oRechnung->getBruttoBetrag()) {
                        $tplRechnungsDS->replace("IconImageName", "gem_cancel_1.png");
                    } elseif ($oRechnung->getEingangsBetrag() > $oRechnung->getBruttoBetrag()) {
                        $tplRechnungsDS->replace("IconImageName", "gem_remove.png");
                    }
                    $tplRechnungsDS->replace("IconImageName", "gem_okay.png");
                }
                $tplRechnungsDS->replace("EingangsBetrag", $oRechnung->getBruttoBetrag(true));
                $tplRechnungsDS->replace("IconImageName", "sprocket_light.png");
                $tplRechnungsDS->replace("EingangsDatum", date("d.m.Y"));
                
                $summe += $oRechnung->getNettoBetrag();
                $bruttoSumme += $oRechnung->getBruttoBetrag();
                $tplRechnungsDS->next();
            }
        } else {
            // Auskommentiert, z.B. wenn es Rechnungen aus dem vorherhige Jahr gibt aber im aktuellen noch keine geschrieben wurde.
            $tplRechnungen->replace("disabled", "");
            $tplRechnungsDS->loadNewTemplate("templates/rechnung_liste_keine.tpl");
            $tplRechnungsDS->next();
        }
        
        // Statistische Angaben
        $tplRechnungen->replace("AnzahlRechnungen", $cRechnungsListe->getSize());
        $tplRechnungen->replace("GesamtNetto", Rechnung::toWaehrung($summe));
        $tplRechnungen->replace("GesamtBrutto", Rechnung::toWaehrung($bruttoSumme));
        $tplRechnungen->replace("ZeitraumVon", date("d.m.Y", strtotime($selectedVon)));
        $tplRechnungen->replace("ZeitraumBis", date("d.m.Y", strtotime($selectedBis)));
        
        // Ausgabe der Liste
        $tplRechnungen->replace("RechnungsListe", $tplRechnungsDS->getOutput());
        return $tplRechnungen;
    }

    #[Override]
    public function preparePost(): void
    {
        // nichts zu tun
    }

    #[Override]
    public function executePost()
    {
        return $this->executeGet();
    }
}