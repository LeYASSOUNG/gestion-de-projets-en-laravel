<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Modèle Eloquent représentant un Paiement (encaissement client).
 *
 * Un paiement enregistre un versement effectué par un client pour un projet.
 * Le montant est chiffré au repos pour la confidentialité des données financières.
 *
 * @property int         $id
 * @property int         $project_id      ID du projet associé
 * @property float       $amount          Montant du versement (chiffré en BDD)
 * @property \Illuminate\Support\Carbon $payment_date    Date du règlement
 * @property string|null $payment_method  Mode de paiement (virement, chèque, espèce, etc.)
 * @property string|null $reference       Référence de transaction / reçu
 * @property int         $created_by      ID de l'utilisateur ayant enregistré le paiement
 */
class Payment extends Model
{
    use SoftDeletes;

    /**
     * Champs autorisés à l'assignation de masse.
     */
    protected $fillable = [
        'project_id',
        'amount',
        'payment_date',
        'payment_method',
        'reference',
        'created_by',
    ];

    /**
     * Conversions automatiques des types.
     * Le montant est chiffré ('encrypted') pour la sécurité au repos.
     */
    protected $casts = [
        'amount'       => 'encrypted',
        'payment_date' => 'date',
    ];

    // ─── Relations ───────────────────────────────────────────────

    /**
     * Le projet auquel ce paiement est rattaché.
     */
    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    /**
     * L'utilisateur qui a saisi cet encaissement.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}

