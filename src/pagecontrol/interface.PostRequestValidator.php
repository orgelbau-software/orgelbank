<?php

interface PostRequestValidator
{

    public function validatePostRequest(): bool;

    public function handleInvalidPost();
}
?>