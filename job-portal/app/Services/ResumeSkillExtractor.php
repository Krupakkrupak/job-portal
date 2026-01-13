<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;

class ResumeSkillExtractor
{
    public function pdfParsingAvailable(): bool
    {
        return class_exists(\Smalot\PdfParser\Parser::class);
    }

    public function extractSkills(string $disk, string $path): array
    {
        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));

        $text = '';

        if ($ext === 'txt') {
            $text = Storage::disk($disk)->get($path);
        } elseif ($ext === 'pdf') {
            if ($this->pdfParsingAvailable()) {
                $absolutePath = Storage::disk($disk)->path($path);
                $parser = new \Smalot\PdfParser\Parser();
                $pdf = $parser->parseFile($absolutePath);
                $text = (string) $pdf->getText();
            }
        }

        $textLower = mb_strtolower($text);
        $knownSkills = config('skills', []);

        $found = [];
        foreach ($knownSkills as $key => $skill) {
            // Handle both array format (new) and string format (old)
            $skillName = is_array($skill) ? $key : $skill;
            $needle = mb_strtolower($skillName);
            if ($needle !== '' && str_contains($textLower, $needle)) {
                $found[] = $skillName;
            }
        }

        return array_values(array_unique($found));
    }
}
