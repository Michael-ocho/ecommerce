<?php

namespace App\Models;

use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Model;
use RalphJSmit\Laravel\SEO\Support\HasSEO;
use RalphJSmit\Laravel\SEO\Support\SEOData;

class Product extends Model
{
    use HasSEO;


    protected $guarded = [];

    public function getDynamicSEOData()
    {
        return new SEOData(
            title: $this->title,
            description: $this->description,
            image: $this->image
        );
    }

}
