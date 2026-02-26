<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DemandeAgrement extends Model
{
    protected $table = 'demande_agrements';

    protected $fillable = [
        'company_name', 'domaines', 'activite_principale', 'activite_concernee',
        'marques_rep', 'contacts',
        'sig_nom', 'sig_prenom', 'sig_fonction', 'sig_tel', 'sig_fax',
        'sig_email', 'sig_date', 'sig_signature',
        'raison_sociale', 'adresse', 'ville', 'code_postal', 'pays',
        'telephone', 'fax', 'site_web', 'statut_juridique',
        'num_rc', 'ninea', 'capital', 'num_compte', 'ref_bancaires',
        'appartient_groupe', 'nom_groupe', 'cga_sans', 'cga_avec',
        'fournisseurs', 'rh', 'periode_exercice', 'date_debut', 'date_cloture',
        'sys_os', 'sys_os_fourn', 'sys_log', 'sys_log_fourn',
        'sys_mail', 'sys_mail_fourn', 'sys_net', 'sys_net_fourn',
        'experiences', 'supervision_org', 'supervision_presence',
        'accidents_rapports', 'qualif_prevention', 'epi_adequats',
        'referentiel_reconnu', 'referentiel_lequel', 'iso14001',
        'sies_isrs', 'mase', 'autre_systeme', 'autre_systeme_prec',
        'politique_secu', 'personnel_consignes', 'carnets_accidents', 'carnets_numeros',
        'file_quitus', 'file_plaquette', 'file_organigramme', 'file_qualifications',
        'file_assurance', 'file_rc_ninea', 'file_attestation_css', 'file_attestation_ipres',
        'file_attestation_fisc', 'file_attestation_insp', 'file_agences',
        'file_carnet_accident', 'file_cga_signees', 'file_cert_qualite',
        'file_cert_env', 'file_cert_secu', 'file_charte_env', 'file_charte_qualite',
        'file_charte_secu_nc', 'file_credit_douanes', 'file_agrement_douanes',
        'status', 'admin_notes',
    ];

    protected $casts = [
        'domaines'     => 'array',
        'contacts'     => 'array',
        'fournisseurs' => 'array',
        'rh'           => 'array',
        'experiences'  => 'array',
        'sig_date'     => 'date',
        'date_debut'   => 'date',
        'date_cloture' => 'date',
    ];

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'pending'  => 'En attente',
            'reviewed' => 'En cours d\'examen',
            'approved' => 'Approuvée',
            'rejected' => 'Rejetée',
            default    => $this->status,
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'pending'  => 'amber',
            'reviewed' => 'sky',
            'approved' => 'emerald',
            'rejected' => 'red',
            default    => 'slate',
        };
    }

    /** Retourne les chemins de tous les fichiers uploadés (non null) */
    public function getUploadedFiles(): array
    {
        $fileFields = [
            'file_quitus'           => 'Quitus fiscal',
            'file_plaquette'        => 'Plaquette de présentation',
            'file_organigramme'     => 'Organigramme',
            'file_qualifications'   => 'Qualifications & Habilitations',
            'file_assurance'        => 'Certificat d\'assurance',
            'file_rc_ninea'         => 'RC et NINEA',
            'file_attestation_css'  => 'Attestation CSS',
            'file_attestation_ipres'=> 'Attestation IPRES',
            'file_attestation_fisc' => 'Attestation fiscale',
            'file_attestation_insp' => 'Attestation Inspection du travail',
            'file_agences'          => 'Liste des agences',
            'file_carnet_accident'  => 'Carnet d\'accident',
            'file_cga_signees'      => 'CGA signées',
            'file_cert_qualite'     => 'Certificat Qualité',
            'file_cert_env'         => 'Certificat Environnement',
            'file_cert_secu'        => 'Certificat Sécurité',
            'file_charte_env'       => 'Charte Environnement',
            'file_charte_qualite'   => 'Charte Qualité',
            'file_charte_secu_nc'   => 'Charte Sécurité (non certifié)',
            'file_credit_douanes'   => 'Crédit Douanes',
            'file_agrement_douanes' => 'Agrément Douanes',
        ];

        $result = [];
        foreach ($fileFields as $field => $label) {
            if ($this->$field) {
                $result[] = ['field' => $field, 'label' => $label, 'path' => $this->$field];
            }
        }
        return $result;
    }
}
