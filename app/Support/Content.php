<?php

namespace App\Support;

use App\Models\Setting;
use Illuminate\Support\HtmlString;

class Content
{
    /** @return array<string, array<string, mixed>> */
    public static function fields(): array
    {
        return array_merge(...array_values(config('portfolio.sections')));
    }

    /** @return array<string, string> */
    public static function defaults(): array
    {
        return array_map(fn (array $field) => $field['default'], self::fields());
    }

    /** @return array<string, string> */
    public static function all(): array
    {
        return array_merge(self::defaults(), Setting::pluck('value', 'name')->all());
    }

    /** Escaped text that keeps its line breaks. */
    public static function lines(?string $text): HtmlString
    {
        return new HtmlString(preg_replace('/\R/u', '<br>', e(trim((string) $text))));
    }

    /** Heading text: new line = <br>, *stars* = <em>. */
    public static function heading(?string $text): HtmlString
    {
        return new HtmlString(preg_replace('/\*([^*]+)\*/', '<em>$1</em>', self::lines($text)->toHtml()));
    }
}
