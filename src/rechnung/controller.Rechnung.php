<?php

class RechnungController
{

    public static function druckeEndrechnung()
    {
        RequestHandler::handle(new EndRechnungErstellenAction());
    }

    public static function neueEndrechnung()
    {
        RequestHandler::handle(new EndRechnungEingabeAction());
    }

    public static function druckeAbschlagsrechnung()
    {
        RequestHandler::handle(new AbschlagsRechnungErstellenAction());
    }

    public static function neueAbschlagsrechnung()
    {
        RequestHandler::handle(new AbschlagsRechnungEingabeAction());
    }

    public static function druckeStundenrechnung()
    {
        RequestHandler::handle(new StundenRechnungErstellenAction());
    }

    public static function neueStundenrechnung()
    {
        RequestHandler::handle(new StundenRechnungEingabeAction());
    }

    public static function druckePflegerechnung()
    {
        RequestHandler::handle(new PflegeRechnungErstellenAction());
    }

    public static function neuePflegerechnung()
    {
        RequestHandler::handle(new PflegeRechnungEingabeAction());
    }

    /**
     * Zeigt eine Liste aller Rechnungen an mit der Möglichkeit der Filterung nach bestimmten Kriterien
     */
    public static function zeigeRechnungsListe()
    {
        RequestHandler::handle(new RechnungsListeAction());
    }

    public static function zeigeReadOnlyRechnung()
    {
        RequestHandler::handle(new RechnungReadOnlyRechnungAction());
    }

    public static function loescheRechnung()
    {
       RequestHandler::handle(new RechnungLoeschenAction());
    }

    public static function verbucheEingangsRechnung()
    {
        RequestHandler::handle(new RechnungVerbuchenAction());
    }

    public static function sucheRechnungsPosition()
    {
        RequestHandler::handle(new RechnungsPositionsSuggestionAction());
    }

    public static function erstelleXRechnung()
    {
        RequestHandler::handle(new XRechnungsAction());
    }
}
?>