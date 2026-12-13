<?php

/**
 * Gemeinde
 * 
 * @package 
 */
class Gemeinde extends SimpleDatabaseStorageObjekt
{

    /**
     * KirchenID.
     * @var int
     */
    private $iKID;
    
    /**
     * KundenNr
     * @var string KundenNr
     */
    private $strKundenNr;

    /**
     * Name der Kirche
     * @var string
     */
    private $strKirche;

    /**
     * 
     * @var string Rechnungs Anschrift
     */
    private $strRAnschrift;

    /**
     * 
     * @var string Rechnungsanschrift Name
     */
    private $strRGemeinde;

    /**
     * 
     * @var string E-Rechnung LeitwegID
     */
    private $strLeitwegID;

    /**
     * 
     * @var string E-Rechnung Versandadresse fuer Rechnungen
     */
    private $strRechnungsEmail;

    /**
     * 
     * @var string E-Rechnung Abteilung fuer Rechnungen
     */
    private $strRechnungsAbteilung;

    /**
     * Bezirk
     * 
     * @var int Bezirk
     */
    private $iBID;

    /**
     * Distanz von der Firmenadresse zur Gemeinde
     * @var float Distanz in KM
     */
    private $iDistanz;

    /**
     * Fahrtzeit von der Firmenadresse zur Gemeinde
     * @var string Fahrtzeit in HH:MM
     */
    private $strFahrtzeit;

    /**
     * Status der Gemeinde. Geloescht oder Aktiv.
     * @var string
     */
    private $strAktiv;

    /**
     * @var int Ansprechpartner ID des Hauptansprechpartners
     */
    private $iAID;

    /**
     * 
     * @var int AdressID der Kirchenanschrift
     */
    private $iKircheAdressId;

    /**
     * AdressID der Rechnungsanschrift
     * @var int AdressID der Rechnungsanschrift
     */
    private $iRechnungAdressId;

    /**
     * @var Adresse Not Persistent. Adresse der Kirche als Text
     */
    private $iKircheAdress = null; // not persistent

    /**
     * 
     * @var Adresse Not Persistent. Rechnungsadresse der Kirche als Text
     */
    private $iRechnungAdress = null; // not persistent

    public function __construct($iID = 0, $primaryKey = "g_id", $tableName = "gemeinde", $tablePrefix = "g_")
    {
        parent::__construct($iID, $primaryKey, $tableName, $tablePrefix);
    }

    public function __toString()
    {
        return "Gemeinde[ID: " . $this->getID() . ", BEZ: " . $this->getKirche() . "]";
    }

    protected function generateHashtable()
    {
        $ht = new HashTable();
        
        $ht->add("k_id", $this->getKID());
        $ht->add("g_kundennr", $this->getKundenNr());
        $ht->add("g_leitwegid", $this->getLeitwegID());
        $ht->add("g_rechnungsemail", $this->getRechnungsEmail());
        $ht->add("g_rechnungsabteilung", $this->getRechnungsAbteilung());
        $ht->add("g_kirche", $this->getKirche());
        $ht->add("g_ranschrift", $this->getRAnschrift());
        $ht->add("g_rgemeinde", $this->getRGemeinde());
        $ht->add("b_id", $this->getBID());
        $ht->add("b_distanz", $this->getDistanz());
        $ht->add("b_fahrzeit", $this->getFahrtzeit());
        $ht->add("g_aktiv", $this->getAktiv());
        $ht->add("a_hauptid", $this->getAID());
        $ht->add("g_kirche_aid", $this->getKircheAdressId());
        $ht->add("g_rechnung_aid", $this->getRechnungAdressId());
        
        return $ht;
    }

    protected function laden()
    {
        $rs = $this->result;
        $this->setID($rs['g_id']);
        $this->setKID($rs['k_id']);
        $this->setKundennr($rs['g_kundennr']);
        $this->setLeitwegID($rs['g_leitwegid']);
        $this->setRechnungsEmail($rs['g_rechnungsemail']);
        $this->setRechnungsAbteilung($rs['g_rechnungsabteilung']);
        $this->setKirche($rs['g_kirche']);
        $this->setRAnschrift($rs['g_ranschrift']);
        $this->setRGemeinde($rs['g_rgemeinde']);
        $this->setBID($rs['b_id']);
        $this->setDistanz($rs['b_distanz']);
        $this->setFahrtzeit($rs['b_fahrzeit']);
        $this->setAktiv($rs['g_aktiv']);
        $this->setAID($rs['a_hauptid']);
        $this->setKircheAdressId($rs['g_kirche_aid']);
        $this->setRechnungAdressId($rs['g_rechnung_aid']);
        $this->setCreatedAt($rs['g_createdate']);
        
        $this->setPersistent(true);
    }

    public function loeschen()
    {
        Trace::addStart(__METHOD__);
        $sql = "UPDATE gemeinde SET g_aktiv = 0 WHERE g_id = " . $this->getID();
        $sqlOrgel = "UPDATE orgel x SET x.g_id = NULL WHERE g_id =" . $this->getID();
        $sqlAnsprechpartner = "DELETE FROM gemeindeansprechpartner WHERE g_id=" . $this->getID();
        
        $db = DB::getInstance();
        $db->NonSelectQuery($sql);
        $db->NonSelectQuery($sqlOrgel);
        $db->NonSelectQuery($sqlAnsprechpartner);
        Trace::addExit(__METHOD__);
    }

    public function speichern($objektNachSpeichernNeuLaden = true)
    {
        if ($this->getKircheAdresse() != null) {
            $this->getKircheAdresse()->speichern(true);
            $this->setKircheAdressId($this->getKircheAdresse()->getID());
        }
        
        if ($this->getRechnungAdresse() != null) {
            $this->getRechnungAdresse()->speichern(true);
            $this->setRechnungAdressId($this->getRechnungAdresse()->getID());
        }
        parent::speichern($objektNachSpeichernNeuLaden);
    }

    public function getAID(): int
    {
        return $this->iAID;
    }

    public function getBID(): int
    {
        return $this->iBID;
    }

    public function getDistanz(): float
    {
        return $this->iDistanz;
    }

    public function getKID(): int
    {
        return $this->iKID;
    }

    public function getAktiv(): string|null
    {
        return $this->strAktiv;
    }

    public function getFahrtzeit(): string|null
    {
        return $this->strFahrtzeit;
    }

    public function getRAnschrift(): string|null
    {
        return $this->strRAnschrift;
    }

    public function getLeitwegID(): string|null
    {
        return $this->strLeitwegID;
    }

    public function getRGemeinde(): string|null
    {
        return $this->strRGemeinde;
    }

    /**
     * 
     * @param int $iAID ID des Hauptansprechpartner.
     * @return void 
     */
    public function setAID($iAID)
    {
        if ($this->iAID != $iAID) {
            $this->iAID = $iAID;
            $this->setChanged(true);
        }
    }

    /**
     * 
     * @param int $iBID ID des Bezirks.
     * @return void 
     */
    public function setBID($iBID)
    {
        if ($this->iBID != $iBID) {
            $this->iBID = $iBID;
            $this->setChanged(true);
        }
    }

    /**
     * 
     * @param float $iDistanz Distanz in KM zum Firmensitz.
     * @return void 
     */
    public function setDistanz($iDistanz): void
    {
        if ($this->iDistanz != $iDistanz) {
            $this->iDistanz = $iDistanz;
            $this->setChanged(true);
        }
    }

    /**
     * Konfession der Gemeinde.
     * 
     * @param int $iKID ID der Konfession.
     * @return void 
     */
    public function setKID($iKID): void
    {
        if ($this->iKID != $iKID) {
            $this->iKID = $iKID;
            $this->setChanged(true);
        }
    }

    /**
     * 
     * @param string $strAktiv Status der Gemeinde
     * @return void 
     */
    public function setAktiv($strAktiv): void
    {
        if ($this->strAktiv != $strAktiv) {
            $this->strAktiv = $strAktiv;
            $this->setChanged(true);
        }
    }

    /**
     * 
     * @param float $strFahrtzeit Fahrtzeit in HH:MM vom Firmensitz
     * @return void 
     */
    public function setFahrtzeit($strFahrtzeit): void
    {
        if ($this->strFahrtzeit != $strFahrtzeit) {
            $this->strFahrtzeit = $strFahrtzeit;
            $this->setChanged(true);
        }
    }

    /**
     * 
     * @param string $strRAnschrift Rechnungsanschrift
     * @return void 
     */
    public function setRAnschrift($strRAnschrift): void
    {
        if ($this->strRAnschrift != $strRAnschrift) {
            $this->strRAnschrift = $strRAnschrift;
            $this->setChanged(true);
        }
    }

    /**
     * Rechnungsanschrift
     * @param string $strRGmeinde Rechnungsanschrift Name.
     * @return void 
     */
    public function setRGemeinde($strRGmeinde): void
    {
        if ($this->strRGemeinde != $strRGmeinde) {
            $this->strRGemeinde = $strRGmeinde;
            $this->setChanged(true);
        }
    }

    /**
     * LeitwegID
     * @param string $strLeitwegID XRechnung LeitwegID.
     * @return void 
     */
    public function setLeitwegID($strLeitwegID): void
    {
        if ($this->strLeitwegID != $strLeitwegID) {
            $this->strLeitwegID = $strLeitwegID;
            $this->setChanged(true);
        }
    }

    public function getKirche(): string
    {
        return $this->strKirche;
    }

    /**
     * 
     * @param string $strKirche Name der Kirche
     * @return void 
     */
    public function setKirche($strKirche)
    {
        if ($this->strKirche != $strKirche) {
            $this->strKirche = $strKirche;
            $this->setChanged(true);
        }
    }

    public function isKatholisch()
    {
        if ($this->getKID() == 2)
            return true;
        return false;
    }

    public function isEvangelisch()
    {
        if ($this->getKID() == 1)
            return true;
        return false;
    }

    public function isSonstiges()
    {
        if ($this->getKID() == 3)
            return true;
        return false;
    }

    public function isLuthrisch()
    {
        if ($this->getKID() == 4)
            return true;
        return false;
    }

    public function isMehthodistisch()
    {
        if ($this->getKID() == 5)
            return true;
        return false;
    }

    /**
     * Gibt die Ansprechpartner der Gemeinde zurück
     *
     * @param string $strOrderBy            
     * @return DatabaseStorageObjektCollection
     *
     */
    public function getAnsprechpartner($strOrderBy = null): DatabaseStorageObjektCollection
    {
        return AnsprechpartnerUtilities::getGemeindeAnsprechpartner($this->getID(), $strOrderBy);
    }

    public function getOrgeln($strOrderBy = null): DatabaseStorageObjektCollection
    {
        return OrgelUtilities::getGemeindeOrgeln($this->getID(), $strOrderBy);
    }

    public function getKircheAdressId(): int|null
    {
        return $this->iKircheAdressId;
    }

    /**
     * 
     * @param int $adressId AdressID der Kirche.
     * @return void 
     */
    public function setKircheAdressId($adressId): void
    {
        if ($this->iKircheAdressId != $adressId) {
            $this->iKircheAdressId = $adressId;
            $this->setChanged(true);
        }
    }

    /**
     * 
     * @return Adresse|null Adresse der Kirche. Null wenn bei der Neuanlage noch keine Adresse gesetzt wurde.
     */
    public function getKircheAdresse(): Adresse|null
    {
        if ($this->iKircheAdress == null) {
            $this->iKircheAdress = new Adresse($this->getKircheAdressId());
        }
        return $this->iKircheAdress;
    }

    public function getRechnungAdressId(): int
    {
        return $this->iRechnungAdressId;
    }

    /**
     * 
     * @param int $adressId AdressID der Rechnungsanschrift.
     * @return void 
     */
    public function setRechnungAdressId($adressId): void
    {
        if ($this->iRechnungAdressId != $adressId) {
            $this->iRechnungAdressId = $adressId;
            $this->setChanged(true);
        }
    }
    
    public function getKundenNr(): string
    {
        return $this->strKundenNr;
    }
    
    /**
     * 
     * @param string $pKundenNr Kundennummer der Gemeinde
     * @return void 
     */
    public function setKundenNr($pKundenNr): void
    {
        if ($this->strKundenNr != $pKundenNr) {
            $this->strKundenNr = $pKundenNr;
            $this->setChanged(true);
        }
    }

    /**
     *
     * @return Adresse
     */
    public function getRechnungAdresse(): Adresse
    {
        if ($this->iRechnungAdress == null) {
            $this->iRechnungAdress = new Adresse($this->getRechnungAdressId());
        }
        return $this->iRechnungAdress;
    }

    public function getRechnungsAbteilung(): string|null
    {
        return $this->strRechnungsAbteilung;
    }
    
    /**
     * 
     * @param string $pRechnungsAbteilung Abteilung für Rechnungen
     * @return void 
     */
    public function setRechnungsAbteilung($pRechnungsAbteilung): void
    {
        if ($this->strRechnungsAbteilung != $pRechnungsAbteilung) {
            $this->strRechnungsAbteilung = $pRechnungsAbteilung;
            $this->setChanged(true);
        }
    }

    public function getRechnungsEmail(): string|null
    {
        return $this->strRechnungsEmail;
    }
    
    /**
     * 
     * @param string $pRechnungsEmail Email für Rechnungen
     * @return void 
     */
    public function setRechnungsEmail($pRechnungsEmail): void
    {
        if ($this->strRechnungsEmail != $pRechnungsEmail) {
            $this->strRechnungsEmail = $pRechnungsEmail;
            $this->setChanged(true);
        }
    }
}

?>
