<?php

namespace SilverStripers\UDFSpamProtection\Extension;

use SilverStripe\Control\Controller;
use SilverStripe\Core\Extension;
use SilverStripe\Forms\FieldList;
use SilverStripe\Forms\TextareaField;

class SubmittedFormExtension extends Extension
{

    private static $db = [
        'IPAddress' => 'Varchar',
        'MarkedAsSpam' => 'Boolean',
        'ReasonForSpam' => 'Text'
    ];

    public function updateCMSFields(FieldList $fields)
    {
        $fields->removeByName([
            'MarkedAsSpam',
            'IPAddress',
            'ReasonForSpam'
        ]);
        $fields->insertBefore('Values', TextareaField::create('ReasonForSpam')->setReadonly(true));
    }

    public function onBeforeWrite()
    {
        $form = $this->owner;
        if (empty($form->IPAddress) && Controller::curr() && ($controller = Controller::curr())) {
            $form->IPAddress = $controller->getRequest()->getIP();
        }
    }
}
