<?php

namespace App\Enums;

enum PrintableDocumentLogAction: string
{
    case Print = 'print';
    case Download = 'download';
}
