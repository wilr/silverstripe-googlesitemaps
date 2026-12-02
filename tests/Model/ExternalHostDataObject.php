<?php

namespace Wilr\GoogleSitemaps\Tests\Model;

use SilverStripe\Dev\TestOnly;
use SilverStripe\ORM\DataObject;

class ExternalHostDataObject extends DataObject implements TestOnly
{
    private static $db = [
        'Priority' => 'Varchar(10)',
    ];

    private static $table_name = 'GoogleSitemapsTest_ExternalHostDataObject';

    public function canView($member = null)
    {
        return true;
    }

    public function AbsoluteLink()
    {
        return 'https://www.example.com/test';
    }
}
