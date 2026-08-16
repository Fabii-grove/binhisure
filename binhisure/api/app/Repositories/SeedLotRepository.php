<?php
namespace App\Repositories;
use App\Domain\SeedLot;
final class SeedLotRepository { public function all(): array { return [new SeedLot('seed-demo-001', 'BINHI-2026-001', 'certified')]; } }
