<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Attributes\WithoutTimestamps;
use Illuminate\Database\Eloquent\Model;

/**
 * A status an article can have.
 *
 * @property string $code
 * @property string $name
 */
#[Table('article_statuses', key: 'code', keyType: 'string', incrementing: false)]
#[WithoutTimestamps]
class ArticleStatusOption extends Model {}
