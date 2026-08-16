<?php
namespace App\Services;
use App\Repositories\SeedLotRepository;
final class SeedLotService { public function __construct(private SeedLotRepository $repo = new SeedLotRepository()) {} public function certifiedCount(): int { return count(array_filter($this->repo->all(), fn($lot) => $lot->status === 'certified')); } }
