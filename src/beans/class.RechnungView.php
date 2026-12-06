<?php

class RechnungView extends Rechnung
{

    /**
     * 
     * @var string Name der Gemeinde
     */
    private $gemeindeNamen;

    /**
     * 
     * @var string Ort der Gemeinde
     */
    private $gemeindeOrt;

    /**
     * 
     * @var int RechnungsTyp ID.
     */
    private $rechnungsTypId;

    /**
     * 
     * @var string RechnungsTyp als Text.
     */
    private $rechnungsTyp;

    public function errechneGesamtBetrag($speichern = false): void
    {
        $speichern;
    }

    public function getGemeindeName(): string
    {
        return $this->gemeindeNamen;
    }

    /**
     * 
     * @param string $strGemeindeName Name der Gemeinde
     * @return void 
     */
    public function setGemeindeName($strGemeindeName): void
    {
        $this->gemeindeNamen = $strGemeindeName;
    }

    public function getGemeindeOrt(): string
    {
        return $this->gemeindeOrt;
    }

    /**
     * 
     * @param string $strGemeindeOrt Name der Gemeinde
     * @return void 
     */
    public function setGemeindeOrt($strGemeindeOrt): void
    {
        $this->gemeindeOrt = $strGemeindeOrt;
    }

    public function getRechnungsTyp(): string
    {
        return $this->rechnungsTyp;
    }

    /**
     * 
     * @param string $rechnungsTyp TypID der Rechnung als Text.
     * @return void 
     */
    public function setRechnungsTyp($rechnungsTyp): void
    {
        $this->rechnungsTyp = $rechnungsTyp;
    }

    public function getRechnungsTypId(): int
    {
        return $this->rechnungsTypId;
    }

    /**
     * 
     * @param int $rechnungsTypId ID des RechnungsTyps.
     * @return void 
     */
    public function setRechnungsTypId($rechnungsTypId): void
    {
        $this->rechnungsTypId = $rechnungsTypId;
    }
    
    public function getType(): int {
        return $this->getRechnungsTypId();
    }
}
?>