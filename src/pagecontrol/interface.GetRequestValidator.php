<?php

interface GetRequestValidator
{

    public function validateGetRequest(): bool;

    public function handleInvalidGet();
}
?>