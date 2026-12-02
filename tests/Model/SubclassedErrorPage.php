<?php

namespace Wilr\GoogleSitemaps\Tests\Model;

use SilverStripe\Dev\TestOnly;
use SilverStripe\ErrorPage\ErrorPage;

class SubclassedErrorPage extends ErrorPage implements TestOnly
{
    private static $table_name = 'GoogleSitemapsTest_SubclassedErrorPage';
}
