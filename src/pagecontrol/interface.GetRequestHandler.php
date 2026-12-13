<?php

interface GetRequestHandler
{

    public function validateGetRequest(): bool;

    public function handleInvalidGet();

    public function prepareGet(): void;

    public function executeGet();
}
?>