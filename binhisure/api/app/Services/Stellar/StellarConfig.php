<?php
namespace App\Services\Stellar;
final class StellarConfig { public function __construct(public string $network, public string $contractId) {} public static function fromEnv(): self { return new self($_ENV['STELLAR_NETWORK'] ?? 'testnet', $_ENV['STELLAR_CONTRACT_ID'] ?? ''); } }
