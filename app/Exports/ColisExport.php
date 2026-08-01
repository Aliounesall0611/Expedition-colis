<?php
// app/Exports/ColisExport.php

namespace App\Exports;

use App\Models\Coli;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithTitle;

class ColisExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize, WithStyles, WithColumnWidths, WithTitle
{
    protected $userId;

    public function __construct($userId = null)
    {
        $this->userId = $userId;
    }

    public function query()
    {
        $query = Coli::with(['bureauOrigine', 'bureauDestinataire']);

        if ($this->userId) {
            $query->where('expediteur_id', $this->userId);
        }

        return $query->orderBy('created_at', 'desc');
    }

    public function headings(): array
    {
        return [
            'Référence',
            'Expéditeur',
            'Destinataire',
            'Téléphone Destinataire',
            'Contenu',
            'Poids (kg)',
            'Statut',
            'Mode de retrait',
            'Mode de paiement',
            'Montant (FCFA)',
            'Bureau Origine',
            'Bureau Destinataire',
            'Date de création',
            'Date d\'arrivée',
            'Date de retrait',
        ];
    }

    public function map($colis): array
    {
        return [
            $colis->reference,
            $colis->expediteur_prenom . ' ' . $colis->expediteur_nom,
            $colis->destinataire_prenom . ' ' . $colis->destinataire_nom,
            $colis->destinataire_telephone,
            $colis->contenu,
            $colis->poids,
            $this->getStatutLibelle($colis->statuCourant),
            $this->getModeRetraitLibelle($colis->modeRetrait),
            $this->getModePaiementLibelle($colis->modePaiement),
            $colis->montant,
            $colis->bureauOrigine->nom ?? 'N/A',
            $colis->bureauDestinataire->nom ?? 'N/A',
            $colis->dateCreation,
            $colis->dateArriveDest,
            $colis->dateRetrait ?? 'Non retiré',
        ];
    }

    private function getStatutLibelle($statut)
    {
        $statuts = [
            'ENREGISTRE' => 'Enregistré',
            'EN_EXPEDITION' => 'En expédition',
            'ARRIVE_AU_BUREAU_DEST' => 'Arrivé au bureau',
            'PRET_RETRAIT_BUREAU' => 'Prêt pour retrait',
            'EN_ATTENTE_LIVRAISON_DOM' => 'Attente livraison',
            'EN_LIVRAISON_DOM' => 'En cours de livraison',
            'LIVRE_BUREAU' => 'Livré au bureau',
            'LIVRE_DOMICILE' => 'Livré à domicile',
            'ECHEC_LIVRAISON_DOM' => 'Échec de livraison',
            'EN_RETOUR_ORIGINE' => 'En retour',
            'RETOURNE_ORIGINE' => 'Retourné',
        ];
        return $statuts[$statut] ?? $statut;
    }

    private function getModeRetraitLibelle($mode)
    {
        return $mode === 'BUREAU' ? 'Retrait au bureau' : 'Livraison à domicile';
    }

    private function getModePaiementLibelle($mode)
    {
        return $mode === 'A_LENVOI' ? 'À l\'envoi' : 'À la réception';
    }

    public function styles(Worksheet $sheet)
    {
        // Style des entêtes
        $sheet->getStyle('1')->applyFromArray([
            'font' => [
                'bold' => true,
                'size' => 12,
                'color' => ['rgb' => 'FFFFFF'],
            ],
            'fill' => [
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'startColor' => ['rgb' => '2C1A0A'],
            ],
        ]);

        // Alternance des couleurs pour les lignes
        $highestRow = $sheet->getHighestRow();
        for ($row = 2; $row <= $highestRow; $row++) {
            if ($row % 2 == 0) {
                $sheet->getStyle($row)->applyFromArray([
                    'fill' => [
                        'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                        'startColor' => ['rgb' => 'FFF8F0'],
                    ],
                ]);
            }
        }
    }

    public function columnWidths(): array
    {
        return [
            'A' => 25,  // Référence
            'B' => 30,  // Expéditeur
            'C' => 30,  // Destinataire
            'D' => 20,  // Téléphone
            'E' => 40,  // Contenu
            'F' => 15,  // Poids
            'G' => 25,  // Statut
            'H' => 20,  // Mode de retrait
            'I' => 20,  // Mode de paiement
            'J' => 20,  // Montant
            'K' => 25,  // Bureau Origine
            'L' => 25,  // Bureau Destinataire
            'M' => 20,  // Date de création
            'N' => 20,  // Date d'arrivée
            'O' => 20,  // Date de retrait
        ];
    }

    public function title(): string
    {
        return 'Mes Colis';
    }
}
