<?php
namespace App\Domain;
final class SeedLot { public function __construct(public string $id, public string $lotCode, public string $status) {} }
