<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('demande_agrements', function (Blueprint $table) {
            $table->id();

            // ── Étape 1 : En-tête & Contacts ──────────────────────────────────
            $table->string('company_name');
            $table->json('domaines');                       // string[]
            $table->string('activite_principale')->nullable();
            $table->string('activite_concernee')->nullable();
            $table->string('marques_rep')->nullable();
            $table->json('contacts');                       // ContactRow[]

            // Signataire
            $table->string('sig_nom', 100);
            $table->string('sig_prenom', 100)->nullable();
            $table->string('sig_fonction', 100)->nullable();
            $table->string('sig_tel', 30)->nullable();
            $table->string('sig_fax', 30)->nullable();
            $table->string('sig_email');
            $table->date('sig_date')->nullable();
            $table->text('sig_signature')->nullable();       // base64 possible

            // ── Étape 2 : Informations Générales ──────────────────────────────
            $table->string('raison_sociale');
            $table->text('adresse');
            $table->string('ville', 100)->nullable();
            $table->string('code_postal', 20)->nullable();
            $table->string('pays', 100)->nullable();
            $table->string('telephone', 30);
            $table->string('fax', 30)->nullable();
            $table->string('site_web')->nullable();
            $table->string('statut_juridique', 100);
            $table->string('num_rc', 100)->nullable();
            $table->string('ninea', 50)->nullable();
            $table->string('capital', 100)->nullable();
            $table->string('num_compte', 100)->nullable();
            $table->text('ref_bancaires')->nullable();
            $table->string('appartient_groupe', 10)->nullable();  // oui/non
            $table->string('nom_groupe')->nullable();
            $table->string('cga_sans')->nullable();
            $table->string('cga_avec')->nullable();

            // ── Étape 3 : Activités & RH ──────────────────────────────────────
            $table->json('fournisseurs')->nullable();        // FournisseurRow[]
            $table->json('rh')->nullable();                  // {salariesCadres, …}
            $table->string('periode_exercice', 100)->nullable();
            $table->date('date_debut')->nullable();
            $table->date('date_cloture')->nullable();
            $table->string('sys_os', 100)->nullable();
            $table->string('sys_os_fourn', 100)->nullable();
            $table->string('sys_log', 100)->nullable();
            $table->string('sys_log_fourn', 100)->nullable();
            $table->string('sys_mail', 100)->nullable();
            $table->string('sys_mail_fourn', 100)->nullable();
            $table->string('sys_net', 100)->nullable();
            $table->string('sys_net_fourn', 100)->nullable();

            // ── Étape 4 : Maintenance ─────────────────────────────────────────
            $table->json('experiences')->nullable();         // ExperienceRow[]
            $table->string('supervision_org', 100)->nullable();
            $table->string('supervision_presence', 100)->nullable();
            $table->string('accidents_rapports', 10)->nullable();
            $table->string('qualif_prevention', 10)->nullable();
            $table->string('epi_adequats', 10)->nullable();

            // ── Étape 5 : Qualité & Environnement ────────────────────────────
            $table->string('referentiel_reconnu', 10)->nullable();
            $table->string('referentiel_lequel')->nullable();
            $table->string('iso14001', 10)->nullable();
            $table->string('sies_isrs', 10)->nullable();
            $table->string('mase', 10)->nullable();
            $table->string('autre_systeme', 10)->nullable();
            $table->string('autre_systeme_prec')->nullable();
            $table->string('politique_secu', 10)->nullable();
            $table->string('personnel_consignes', 10)->nullable();
            $table->string('carnets_accidents', 10)->nullable();
            $table->string('carnets_numeros', 100)->nullable();

            // ── Étape 6 : Pièces Jointes (chemins fichiers) — text hors limite ──
            $table->text('file_quitus')->nullable();
            $table->text('file_plaquette')->nullable();
            $table->text('file_organigramme')->nullable();
            $table->text('file_qualifications')->nullable();
            $table->text('file_assurance')->nullable();
            $table->text('file_rc_ninea')->nullable();
            $table->text('file_attestation_css')->nullable();
            $table->text('file_attestation_ipres')->nullable();
            $table->text('file_attestation_fisc')->nullable();
            $table->text('file_attestation_insp')->nullable();
            $table->text('file_agences')->nullable();
            $table->text('file_carnet_accident')->nullable();
            $table->text('file_cga_signees')->nullable();
            $table->text('file_cert_qualite')->nullable();
            $table->text('file_cert_env')->nullable();
            $table->text('file_cert_secu')->nullable();
            $table->text('file_charte_env')->nullable();
            $table->text('file_charte_qualite')->nullable();
            $table->text('file_charte_secu_nc')->nullable();
            $table->text('file_credit_douanes')->nullable();
            $table->text('file_agrement_douanes')->nullable();

            // ── Statut & Notes Admin ──────────────────────────────────────────
            $table->enum('status', ['pending', 'reviewed', 'approved', 'rejected'])->default('pending');
            $table->text('admin_notes')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('demande_agrements');
    }
};
