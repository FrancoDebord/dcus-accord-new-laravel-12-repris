<?php

namespace App\Models;

use Laravel\Sanctum\PersonalAccessToken as SanctumPersonalAccessToken;

/**
 * Sans connexion explicite, Sanctum::PersonalAccessToken retombe sur la connexion par défaut
 * (l'ancienne base) pour ses propres lookups statiques (validation d'un jeton Bearer), alors que
 * les jetons sont en fait créés sur `new` (hérité de User::$connection via $user->tokens()->create(),
 * cf. Model::newRelatedInstance()) -- écriture et lecture sur deux bases différentes, jeton
 * jamais retrouvé. Enregistré via Sanctum::usePersonalAccessTokenModel() (AppServiceProvider).
 */
class PersonalAccessToken extends SanctumPersonalAccessToken
{
    protected $connection = 'new';
}
