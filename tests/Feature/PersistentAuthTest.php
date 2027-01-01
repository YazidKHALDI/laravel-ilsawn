<?php

use Illuminate\Foundation\Auth\User;
use Illuminate\Support\Facades\File;
use ilsawn\LaravelIlsawn\LaravelIlsawn;
use Livewire\Mechanisms\HandleRequests\HandleRequests;

beforeEach(function () {
    $this->csvPath = base_path((string) config('ilsawn.csv_path', 'lang/ilsawn.csv'));
    File::ensureDirectoryExists(dirname($this->csvPath));
    writeCsvFile($this->csvPath, [['key', 'en', 'fr', 'ar'], ['hello', 'Hello', 'Bonjour', '']]);
});

afterEach(function () {
    LaravelIlsawn::$authUsing = null;
    @unlink($this->csvPath);
});

function callStartEdit($test)
{
    LaravelIlsawn::auth(fn () => true);
    $html = $test->get('/ilsawn')->assertOk()->getContent();
    preg_match('/wire:snapshot="([^"]+)"/', $html, $matches);

    return fn () => $test->withHeaders(['X-Livewire' => '1'])->postJson(app(HandleRequests::class)->getUpdateUri(), [
        'components' => [[
            'snapshot' => html_entity_decode($matches[1], ENT_QUOTES),
            'updates' => [],
            'calls' => [['path' => '', 'method' => 'startEdit', 'params' => ['hello']]],
        ]],
    ]);
}

it('accepts Livewire updates while access is granted', function () {
    callStartEdit($this)()->assertOk();
});

it('rejects Livewire updates once access is revoked', function () {
    $update = callStartEdit($this);
    LaravelIlsawn::auth(fn () => false);

    $update()->assertForbidden();
});

it('gives the auth callback the logged-in user on Livewire updates', function () {
    $this->actingAs(new User);
    $update = callStartEdit($this);
    LaravelIlsawn::auth(fn ($request) => $request->user() !== null);

    $update()->assertOk();
});
