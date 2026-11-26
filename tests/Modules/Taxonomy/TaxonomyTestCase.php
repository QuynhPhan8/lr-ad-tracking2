<?php
namespace Tests\Modules\Taxonomy;

use Tests\Feature\FeatureTestCase;
use Tests\TestCase;

class TaxonomyTestCase extends FeatureTestCase
{
    public static function setUpBeforeClass(): void
    {
        TermTestHelper::prepareTaxonomies();
    }
}