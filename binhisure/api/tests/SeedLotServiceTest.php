<?php
use App\Services\SeedLotService;
assert((new SeedLotService())->certifiedCount() === 1);
