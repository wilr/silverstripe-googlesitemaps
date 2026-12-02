<?php

namespace Wilr\GoogleSitemaps\Tests\Model;

use SilverStripe\Dev\TestOnly;

class ExternalHostDataObject extends TestDataObject implements TestOnly
{
    public function AbsoluteLink()
    {
        return 'https://www.example.com/test';
    }
}
