<?php

abstract class Rechnung extends SimpleDatabaseStorageObjekt
{

    /**
     * 
     * @var string
     */
    protected $nummer;

    /**
     * 
     * @var float
     */
    protected $nettoBetrag;

    /**
     * 
     * @var float
     */
    protected $bruttoBetrag;

    /**
     * 
     * @var float
     */
    protected $MwSt;

    /**
     * 
     * @var float
     */
    protected $MwStSatz = MWST_SATZ;

    /**
     * 
     * @var int
     */
    protected $gemeindeID;

    /**
     * 
     * @var string
     */
    protected $datum;

    /**
     * 
     * @var string
     */
    protected $zieldatum;

    /**
     * 
     * @var string
     */
    protected $eingangsDatum;

    /**
     * 
     * @var string
     */
    protected $eingangsBetrag;

    /**
     * 
     * @var string
     */
    protected $eingangsAnmerkung;

    /**
     * 
     * @var string Optionale Kaeufer Referenz, z.B. Kundenummer, LeitwegID oder anderes.
     */
    protected $kaeuferReferenz;

    // Konstruktor
    public function __construct($iID = 0, $primaryKey = "r_id", $tableName = "rechnung", $tablePrefix = "r_")
    {
        parent::__construct($iID, $primaryKey, $tableName, $tablePrefix);
    }

    // Methoden
    public abstract function errechneGesamtBetrag($speichern = false);
    
    public abstract function getType();

    protected function generateHashtable()
    {
        $ht = new HashTable();
        
        $ht->add($this->tablePrefix . "nummer", $this->getNummer());
        $ht->add("g_id", $this->getGemeindeID());
        $ht->add($this->tablePrefix . "datum", $this->getDatum());
        $ht->add($this->tablePrefix . "zieldatum", $this->getZieldatum());
        $ht->add($this->tablePrefix . "nettobetrag", $this->getNettoBetrag());
        $ht->add($this->tablePrefix . "bruttobetrag", $this->getBruttoBetrag());
        $ht->add($this->tablePrefix . "mwst", $this->getMwSt());
        $ht->add($this->tablePrefix . "mwstsatz", $this->getMwStSatz());
        $ht->add($this->tablePrefix . "eingangsdatum", $this->getEingangsDatum());
        $ht->add($this->tablePrefix . "eingangsbetrag", $this->getEingangsBetrag());
        $ht->add($this->tablePrefix . "eingangsanmerkung", $this->getEingangsAnmerkung());
        $ht->add($this->tablePrefix . "kaeuferreferenz", $this->getKaeuferReferenz());
        return $ht;
    }

    protected function laden()
    {
        $rs = $this->result;
        $this->setId($rs[$this->tablePrefix . "id"]);
        $this->setNummer($rs[$this->tablePrefix . "nummer"]);
        $this->setGemeindeID($rs['g_id']);
        $this->setDatum($rs[$this->tablePrefix . "datum"]);
        $this->setZieldatum($rs[$this->tablePrefix . "zieldatum"]);
        $this->setNettoBetrag($rs[$this->tablePrefix . "nettobetrag"]);
        $this->setBruttoBetrag($rs[$this->tablePrefix . "bruttobetrag"]);
        $this->setMwSt($rs[$this->tablePrefix . "mwst"]);
        $this->setMwStSatz($rs[$this->tablePrefix . "mwstsatz"]);
        $this->setEingangsBetrag($rs[$this->tablePrefix . "eingangsbetrag"]);
        $this->setEingangsDatum($rs[$this->tablePrefix . "eingangsdatum"]);
        $this->setEingangsAnmerkung($rs[$this->tablePrefix . "eingangsanmerkung"]);
        $this->setKaeuferReferenz($rs[$this->tablePrefix . "kaeuferreferenz"]);
    }

    /**
     * Der gesamte Rechnungsbetrag inkl.
     * aller Kosten
     *
     * @return double Rechnungsbetrag
     */
    public function getNettoBetrag($formatiert = false): string|float
    {
        if ($formatiert)
            return Rechnung::toWaehrung($this->nettoBetrag);
        return $this->nettoBetrag;
    }

    /**
     * 
     * @param float $betrag 
     * @param bool $berechneBrutto 
     * @return void 
     */
    public function setNettoBetrag($betrag, $berechneBrutto = false): void
    {
        $this->nettoBetrag = $betrag;
        if ($berechneBrutto === true) {
            $this->berrechneBrutto();
        }
    }

    public function berrechneBrutto(): void
    {
        $this->MwSt = round($this->nettoBetrag * $this->MwStSatz, 2);
        $this->bruttoBetrag = $this->nettoBetrag + $this->MwSt;
    }

    public function getBruttoBetrag($formatiert = false): string|float
    {
        if ($formatiert) {
            return Rechnung::toWaehrung($this->bruttoBetrag);
        }
        return $this->bruttoBetrag;
    }

    /**
     * 
     * @param float $betrag 
     * @return void 
     */
    public function setBruttoBetrag($betrag): void
    {
        $this->bruttoBetrag = $betrag;
    }

    
    /**
     * 
     * @param mixed $betrag
     * @return string
     */
    public static function toWaehrung($betrag): string
    {
        return number_format($betrag, 2, ",", ".");
    }

    public function getDatum($formatiert = false): string
    {
        if ($formatiert) {
            return date("d.m.Y", strtotime($this->datum));
        }
        return $this->datum;
    }

    public function getGemeindeID(): int
    {
        return $this->gemeindeID;
    }

    public function getNummer(): string
    {
        return $this->nummer;
    }

    public function getZieldatum($formatiert = false): string|null
    {
        if ($formatiert && $this->zieldatum != null) {
            return date("d.m.Y", strtotime($this->zieldatum));
        }
        return $this->zieldatum;
    }

    /**
     * Rechnungsdatum
     * @param string $datum 
     * @return void 
     */
    public function setDatum($datum): void
    {
        $this->datum = $datum;
    }

    /**
     * 
     * @param int $gemeindeID 
     * @return void 
     */
    public function setGemeindeID($gemeindeID)
    {
        $this->gemeindeID = $gemeindeID;
    }

    /**
     * 
     * @param string $nummer 
     * @return void 
     */
    public function setNummer($nummer)
    {
        $this->nummer = $nummer;
    }

    /**
     * 
     * @param string $datum 
     * @return void 
     */
    public function setZieldatum($datum): void
    {
        if($datum != "" && $datum != "0000-00-00") {
            $datum = date("Y-m-d", strtotime($datum));
        }
        $this->zieldatum = $datum;
    }

    public function getMwSt($formatiert = false): string|float
    {
        if ($formatiert)
            return Rechnung::toWaehrung($this->MwSt);
        return $this->MwSt;
    }

    public function getMwStSatz()
    {
        return $this->MwStSatz;
    }

    /**
     * 
     * @param mixed $MwSt 
     * @return void 
     */
    public function setMwSt($MwSt): void
    {
        $this->MwSt = $MwSt;
    }

    /**
     * 
     * @param float $MwStSatz 
     * @return void 
     * @throws IllegalArgumentException 
     */
    public function setMwStSatz($MwStSatz): void
    {
        if ($MwStSatz >= 1) {
            throw new IllegalArgumentException("MwSt Satz muss kleiner 1 sein", 0);
        }
        
        if ($MwStSatz <= 0) {
            throw new IllegalArgumentException("MwSt Satz muss groesser 0 sein", 0);
        }
        $this->MwStSatz = $MwStSatz;
    }

    public function getEingangsDatum($formatiert = false): string|null
    {
        if ($formatiert) {
            return date("d.m.Y", strtotime($this->eingangsDatum));
        }
        return $this->eingangsDatum;
    }

    /**
     * 
     * @param bool $formatiert 
     * @return string 
     */
    public function getEingangsBetrag($formatiert = false): string|null
    {
        if ($formatiert)
            return Rechnung::toWaehrung($this->eingangsBetrag);
        return $this->eingangsBetrag;
    }

    /**
     * 
     * @param string $eingangsDatum 
     * @return void 
     */
    public function setEingangsDatum($eingangsDatum): void
    {
        $this->eingangsDatum = $eingangsDatum;
    }

    /**
     * 
     * @param string $eingangsBetrag 
     * @return void 
     */
    public function setEingangsBetrag($eingangsBetrag): void
    {
        $this->eingangsBetrag = $eingangsBetrag;
    }

    public function getEingangsAnmerkung(): string|null
    {
        return $this->eingangsAnmerkung;
    }

    /**
     * 
     * @param string $eingangsAnmerkung 
     * @return void 
     */
    public function setEingangsAnmerkung($eingangsAnmerkung): void
    {
        $this->eingangsAnmerkung = $eingangsAnmerkung;
    }

    /**
     * E-Rechnung Kaeufer/Buyer Referenz
     * @return string|null 
     */
    public function getKaeuferReferenz(): string|null
    {
        return $this->kaeuferReferenz;
    }

    public function setKaeuferReferenz(string|null $kaeuferReferenz): void
    {
        $this->kaeuferReferenz = $kaeuferReferenz;
    }
    
}
?>
