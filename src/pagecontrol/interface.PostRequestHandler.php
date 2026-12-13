<?php

interface PostRequestHandler
{

    public function preparePost(): void;

    public function executePost();
}
?>