<?php
// Bereitet Suchfilter, Karten und Profildaten für die Anzeige auf.
declare(strict_types=1);

require_once __DIR__ . '/../repositories/StartupRepo.php';

final class StartupService
{
    public function __construct(private readonly StartupRepo $repo)
    {
    }

    /**
     * @return string[]
     */
    public function getCategories(): array
    {
        return $this->repo->getApprovedCategories();
    }
    /**
     * Erstellt dynamische Budgetbereiche anhand der vorhandenen Finanzierungsziele.
     *
     * @return array<string, array{label: string, min: float, max: ?float}>
     */
    public function getBudgetRanges(): array
    {
        $fundingGoals = $this->repo->getApprovedFundingGoals();

        if (empty($fundingGoals)) {
            return [];
        }

        $maxFunding = max($fundingGoals);

        // Schrittweite dynamisch anhand des höchsten Finanzierungsziels
        $step = ceil($maxFunding / 4);

        // Auf eine sinnvolle Zahl runden
        $magnitude = pow(10, floor(log10(max(1, $step))));
        $step = ceil($step / $magnitude) * $magnitude;

        $ranges = [];

        for ($min = 0; $min <= $maxFunding; $min += $step) {
            $max = $min + $step;

            // Prüfen, ob Unternehmen in diesem Bereich existieren
            $hasCompanies = false;

            foreach ($fundingGoals as $goal) {
                if ($goal >= $min && $goal < $max) {
                    $hasCompanies = true;
                    break;
                }
            }

            if (!$hasCompanies) {
                continue;
            }

            $key = $min . '-' . $max;

            $label = $min === 0
                ? 'Bis ' . number_format($max, 0, ',', '.') . ' €'
                : number_format($min, 0, ',', '.') . ' € – '
                    . number_format($max, 0, ',', '.') . ' €';

            $ranges[$key] = [
                'label' => $label,
                'min' => (float) $min,
                'max' => (float) $max,
            ];
        }

        // Letzter Bereich: auch den höchsten Betrag einschließen
        if (!empty($ranges)) {
            $lastKey = array_key_last($ranges);
            $ranges[$lastKey]['max'] = null;
        }

        return $ranges;
    }

    /**
     * Validiert den ausgewählten Budgetbereich.
     */
    // Prüft, ob der angefragte Budgetfilter angeboten wird.
    public function resolveSelectedBudget(
        mixed $rawFilter,
        array $availableRanges
    ): string {
        if (!is_string($rawFilter)) {
            return '';
        }

        return array_key_exists($rawFilter, $availableRanges)
            ? $rawFilter
            : '';
    }

    // Prüft, ob die angefragte Branche angeboten wird.
    public function resolveSelectedCategory(mixed $rawFilter, array $availableCategories): string
    {
        if (!is_string($rawFilter)) {
            return '';
        }

        return in_array($rawFilter, $availableCategories, true) ? $rawFilter : '';
    }

    /**
     * @return array<int, array<string, string>>
     */
    // Formatiert die Startup-Daten für die Karten der Übersicht.
    public function getCompanyCards(
     ?string $selectedCategory = null,
     ?float $minFunding = null,
     ?float $maxFunding = null
     ): array
    {
        $rows = $this->repo->findApprovedCompanies($selectedCategory,$minFunding,$maxFunding);
        $cards = [];

        foreach ($rows as $row) {
            $name = (string) ($row['name'] ?? '');
            $description = trim((string) ($row['description'] ?? ''));
            $tagline = trim((string) ($row['tagline'] ?? ''));
            $pitch = trim((string) ($row['short_pitch'] ?? ''));
            $summary = $pitch !== '' ? $pitch : ($description !== '' ? $description : $tagline);

            $founderName = trim((string) ($row['founder_name'] ?? ''));
            $founderBio = trim((string) ($row['founder_bio'] ?? ''));
            $team = $founderName;
            if ($founderBio !== '') {
                $team .= ($team !== '' ? ' – ' : '') . $founderBio;
            }
            if ($team === '') {
                $team = 'Teamangaben folgen.';
            }

            $cards[] = [
                'id'       => (string) ($row['id'] ?? ''),
                'name'     => $name,
                'initials' => $this->makeInitials($name),
                'category' => (string) ($row['category'] ?? ''),
                'address'  => (string) ($row['address'] ?? ''),
                'summary'  => $summary,
                'cover_path' => (string) ($row['cover_path'] ?? ''),
                'logo_path' => (string) ($row['logo_path'] ?? ''),
                'cover_url' => !empty($row['has_cover']) ? 'startup-image.php?id=' . (int) $row['id'] . '&kind=cover' : '',
                'logo_url' => !empty($row['has_logo']) ? 'startup-image.php?id=' . (int) $row['id'] . '&kind=logo' : '',
                ...$this->getFundingMetrics($row),
                'team'     => $team,
            ];
        }

        return $cards;
    }

    /**
     * @return array<string, string>|null
     */
    // Bereitet das ausgewählte Profil für die Detailseite auf.
    public function getCompanyDetails(int $id): ?array
    {
        if ($id <= 0) {
            return null;
        }

        $row = $this->repo->findApprovedCompanyById($id);
        if ($row === null) {
            return null;
        }

        $name = (string) ($row['name'] ?? '');
        $founderName = trim((string) ($row['founder_name'] ?? ''));
        $founderBio = trim((string) ($row['founder_bio'] ?? ''));

        $returnPct = $row['profit_return_pct'] !== null && $row['profit_return_pct'] !== ''
            ? number_format((float) $row['profit_return_pct'], 1, ',', '.') . ' %'
            : 'Auf Anfrage';

        return [
            'id'                 => (string) ($row['id'] ?? ''),
            'name'               => $name,
            'initials'           => $this->makeInitials($name),
            'tagline'            => trim((string) ($row['tagline'] ?? '')),
            'description'        => trim((string) ($row['description'] ?? '')),
            'category'           => (string) ($row['category'] ?? ''),
            'address'            => trim((string) ($row['address'] ?? '')) ?: 'Standort auf Anfrage',
            'telephone'          => trim((string) ($row['telephone'] ?? '')) ?: 'Nicht angegeben',
            'company_valuation'  => $this->formatEur($row['company_valuation'] ?? null),
            ...$this->getFundingMetrics($row),
            'valuation_value'    => (string) ($row['company_valuation'] ?? '0'),
            'minimum_value'      => (string) max(200, (float) ($row['minimum_investment'] ?? 0)),
            'minimum_investment' => $this->formatEur($row['minimum_investment'] ?? null),
            'profit_return_pct'  => $returnPct,
            'founder_name'       => $founderName !== '' ? $founderName : 'Gründerteam',
            'founder_bio'        => $founderBio !== '' ? $founderBio : 'Weitere Informationen zum Team folgen in Kürze.',
        ];
    }

    /** @return array<string, string> */
    // Ermittelt die Kennzahlen zum Finanzierungsstand.
    private function getFundingMetrics(array $row): array
    {
        $goal = (float) ($row['funding_goal'] ?? 0);
        $raised = max(0, (float) ($row['raised_amount'] ?? 0));

        return [
            'funding_goal' => $goal > 0 ? $this->formatEur($goal) : 'Auf Anfrage',
            'raised_amount' => $this->formatEur($raised),
            'remaining_amount' => $goal > 0
                ? $this->formatEur(max(0, $goal - $raised))
                : 'Auf Anfrage',
            'progress_pct' => $goal > 0
                ? (string) min(100, floor(100 * $raised / $goal))
                : '',
        ];
    }

    private function makeInitials(string $name): string
    {
        $parts = preg_split('/\s+/u', trim($name)) ?: [];
        $initials = '';

        foreach (array_slice($parts, 0, 2) as $part) {
            if ($part !== '') {
                $initials .= mb_strtoupper(mb_substr($part, 0, 1, 'UTF-8'), 'UTF-8');
            }
        }

        return $initials !== '' ? $initials : 'SC';
    }

    private function formatEur(mixed $amount): string
    {
        if ($amount === null || $amount === '') {
            return 'Auf Anfrage';
        }

        $value = (float) $amount;
        $decimals = floor($value) === $value ? 0 : 2;
        return number_format($value, $decimals, ',', '.') . ' €';
    }
}
