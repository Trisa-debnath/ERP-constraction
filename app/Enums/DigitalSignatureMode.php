<?php

namespace App\Enums;

enum DigitalSignatureMode: string
{
    case TypedAcknowledgement = 'typed_acknowledgement';
    case UploadedSignature = 'uploaded_signature';
    case DrawnSignature = 'drawn_signature';
    case PhysicalPlaceholder = 'physical_placeholder';

    public static function options(): array
    {
        return [
            self::TypedAcknowledgement->value => 'Typed Acknowledgement',
            self::UploadedSignature->value => 'Uploaded Signature',
            self::DrawnSignature->value => 'Drawn Signature',
            self::PhysicalPlaceholder->value => 'Physical Signature Placeholder',
        ];
    }
}
