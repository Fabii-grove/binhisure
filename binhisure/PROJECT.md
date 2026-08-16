# BinhiSure Project Manifest

Status: `foundation`

BinhiSure is a verified seed lot and germination guarantee platform. It will support QR verification, seed lot traceability, lab results, certifications, recalls, and optional guarantee escrow.

This directory currently contains the root-foundation contract for the project. It is not yet a runnable application.

## Target Stack

- Mobile: Expo, React Native, TypeScript
- Admin web: React, Vite, TypeScript
- Backend: PHP, Laravel REST API, queue workers
- Database: PostgreSQL, Eloquent migrations
- Blockchain: TypeScript Stellar transaction service, Soroban Rust
- Local ports: admin `3110`, API `4110`

## Contracts

- `SeedLotRegistry`
- `SeedGuaranteeEscrow`

## Primary Workflow

Register seed lot -> laboratory result -> certify -> QR scan -> verify.
