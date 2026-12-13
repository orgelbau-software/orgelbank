<?php

class StundenrechnungUtilities
{

    /**
     * 
     * @param int $iGemeindeID 
     * @param string $strOrderBy SQL OrderBy
     * @return StundenRechnung|null 
     */
    public static function getLetzeGemeindeRechnung($iGemeindeID, $strOrderBy = null): StundenRechnung|null
    {
        $sql = "SELECT * FROM rechnung_stunden rs WHERE g_id = " . $iGemeindeID . " ORDER BY rs_datum DESC LIMIT 1";
        $c = StundenrechnungUtilities::queryDB($sql);
        
        if ($c->getSize() == 1)
            return $c->getValueOf(0);
        return null;
    }

    /**
     * 
     * @param string $sql 
     * @return DatabaseStorageObjektCollection 
     */
    private static function queryDB($sql): DatabaseStorageObjektCollection
    {
        $oCol = new DatabaseStorageObjektCollection();
        if (($res = DB::getInstance()->SelectQuery($sql)) !== false) {
            foreach ($res as $rs) {
                $tmp = new StundenRechnung();
                $tmp->doLoadFromArray($rs);
                
                $tmp->setPersistent(true);
                $tmp->setChanged(false);
                
                $oCol->add($tmp);
            }
        }
        return $oCol;
    }
}
?>