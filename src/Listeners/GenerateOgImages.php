<?php

declare(strict_types=1);

namespace App\Listeners;

use Illuminate\Support\Str;
use Intervention\Image\Alignment;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\Format;
use Intervention\Image\Geometry\Factories\CircleFactory;
use Intervention\Image\Geometry\Factories\LineFactory;
use Intervention\Image\Geometry\Factories\RectangleFactory;
use Intervention\Image\Geometry\Point;
use Intervention\Image\ImageManager;
use Intervention\Image\Interfaces\FontInterface;
use Intervention\Image\Interfaces\ImageInterface;
use Intervention\Image\Interfaces\ImageManagerInterface;
use Intervention\Image\Typography\Font;
use Intervention\Image\Typography\FontFactory;
use TightenCo\Jigsaw\Jigsaw;

/**
 * The share images, written as `og-image.webp`: the generic design for the home page,
 * and for each project the same design with its title and summary where the headline is.
 */
final class GenerateOgImages
{
    private const int WIDTH = 1200;

    private const int HEIGHT = 630;

    private const string INK = '#00214d';

    private const string ACCENT = '#00ebc7';

    private const string YELLOW = '#fde24f';

    private const string PLACEHOLDER = '#c5ced9';

    private const string DOMAIN = 'projects.trovster.com';

    /** The widest a project's text runs, short of the cards on the right. */
    private const int WRAP = 580;

    private const int SUMMARY_SIZE = 28;

    private ImageManagerInterface $manager;

    private ImageInterface $image;

    private string $font;

    private string $fontBold;

    public function handle(Jigsaw $jigsaw): void
    {
        $this->manager = ImageManager::usingDriver(Driver::class);
        $this->font = $jigsaw->getSourcePath() . '/_assets/fonts/Gilroy-Light.woff';
        $this->fontBold = $jigsaw->getSourcePath() . '/_assets/fonts/Gilroy-Black.woff';

        $destination = $jigsaw->getDestinationPath();

        $this->setupImage();
        $this->addBadge('PROJECTS');
        $this->text('Projects,', 64, 170, 86);
        $this->text('packages,', 64, 248, 86, self::ACCENT);
        $this->text('experiments.', 64, 326, 86);
        $this->text('by ' . $jigsaw->getConfig('author'), 64, 414, 32, self::ACCENT, bold: false);
        $this->addCards();
        $this->text(self::DOMAIN, 64, 566, 23);
        $this->save("{$destination}/og-image.webp");

        foreach ($jigsaw->getCollection('projects') as $project) {
            $key = $project->getFilename();

            $this->setupImage();
            $this->addBadge('PROJECT');
            $this->addProjectTitle((string) $project->title, $project->summaryText());
            $this->addCards();
            $this->text(self::DOMAIN . "/{$key}", 64, 566, 23);
            $this->save("{$destination}/{$key}/og-image.webp");
        }
    }

    private function save(string $path): void
    {
        file_put_contents($path, (string) $this->image->encodeUsingFormat(Format::WEBP, quality: 90, strip: true));
    }

    /** A white canvas ruled with a faint grid. */
    private function setupImage(): void
    {
        $this->image = $this->manager->createImage(self::WIDTH, self::HEIGHT)->fill('#fffffe');

        for ($x = 0; $x < self::WIDTH; $x += 40) {
            $this->image->drawLine(static function (LineFactory $line) use ($x): void {
                $line->from($x, 0)->to($x, 630)->color('#edf0f3');
            });
        }

        for ($y = 0; $y < self::HEIGHT; $y += 40) {
            $this->image->drawLine(static function (LineFactory $line) use ($y): void {
                $line->from(0, $y)->to(1200, $y)->color('#edf0f3');
            });
        }
    }

    /** The initials badge and the label beside it. */
    private function addBadge(string $label): void
    {
        $this->rectangle(69, 53, 52, 52, self::INK);
        $this->rectangle(64, 48, 52, 52, self::ACCENT);
        $this->image->text('TM', 90, 74, function (FontFactory $font): void {
            $font->filename($this->fontBold);
            $font->size(23);
            $font->color(self::INK);
            $font->align(Alignment::CENTER, Alignment::CENTER);
        });

        $this->text($label, 136, 64, 22);
    }

    /** The project's title and summary, centred down the left side. */
    private function addProjectTitle(string $title, string $summary): void
    {
        $title = Str::squish(strip_tags($title));
        $summary = Str::limit($summary, 140, '…', preserveWords: true);
        $size = Str::length($title) > 30 ? 56 : 72;
        $gap = 28;

        $titleFont = new Font($this->fontBold)->setSize($size)->setLineHeight(1.2)->setWrapWidth(self::WRAP);
        $summaryFont = new Font($this->font)->setSize(self::SUMMARY_SIZE)->setLineHeight(1.5)->setWrapWidth(self::WRAP);

        $titleHeight = $this->blockHeight($title, $titleFont);
        $height = $summary === '' ? $titleHeight : $titleHeight + $gap + $this->blockHeight($summary, $summaryFont);
        $top = (int) max(140, (630 - $height) / 2);

        $this->paragraph($title, $this->fontBold, $size, 1.2, $top);

        if ($summary !== '') {
            $this->paragraph($summary, $this->font, self::SUMMARY_SIZE, 1.5, (int) ($top + $titleHeight + $gap));
        }
    }

    /** A browser window of skeleton cards, on two offset plates. */
    private function addCards(): void
    {
        $this->rectangle(704, 100, 400, 432, self::ACCENT);
        $this->rectangle(736, 132, 400, 432, self::YELLOW);
        $this->rectangle(720, 116, 400, 432, '#f2f4f6');

        $this->rectangle(721, 149, 398, 398, '#fffffe', border: false);

        foreach ([170, 362] as $y) {
            foreach ([742, 934] as $x) {
                $this->skeletonCard($x, $y);
            }
        }

        foreach ([self::ACCENT, self::YELLOW, '#ff5470'] as $index => $colour) {
            $this->image->drawCircle(static function (CircleFactory $circle) use ($index, $colour): void {
                $circle->at(738 + $index * 14, 132)->radius(4)->background($colour)->border(self::INK);
            });
        }
    }

    private function skeletonCard(int $x, int $y): void
    {
        $this->rectangle($x - 4, $y - 4, 168, 170, self::ACCENT);
        $this->rectangle($x + 4, $y + 4, 168, 170, self::YELLOW);
        $this->rectangle($x, $y, 168, 170, '#f2f4f6');

        $this->rectangle($x + 14, $y + 17, 32, 5, self::PLACEHOLDER, border: false);
        $this->rectangle($x + 122, $y + 14, 30, 30, '#fffffe');
        $this->rectangle($x + 14, $y + 63, 85, 10, self::PLACEHOLDER, border: false);
        $this->rectangle($x + 14, $y + 86, 132, 5, self::PLACEHOLDER, border: false);
        $this->rectangle($x + 14, $y + 99, 108, 5, self::PLACEHOLDER, border: false);
        $this->rectangle($x + 14, $y + 118, 38, 12, self::PLACEHOLDER, border: false);
        $this->rectangle($x + 60, $y + 118, 44, 12, self::PLACEHOLDER, border: false);
        $this->rectangle($x + 14, $y + 148, 61, 5, self::ACCENT, border: false);
    }

    /** A wrapped block's height, from the top of its first line to the foot of its last. */
    private function blockHeight(string $text, FontInterface $font): float
    {
        $fonts = $this->image->driver()->fontProcessor();
        $lines = count($fonts->textBlock($text, $font, new Point(0, 0))->lines());

        return $fonts->capHeight($font) + ($lines - 1) * $fonts->leading($font);
    }

    private function paragraph(string $text, string $file, int $size, float $lineHeight, int $top): void
    {
        $this->image->text($text, 64, $top, static function (FontFactory $font) use ($file, $size, $lineHeight): void {
            $font->filename($file);
            $font->size($size);
            $font->color(self::INK);
            $font->lineHeight($lineHeight);
            $font->wrap(self::WRAP);
            $font->align(Alignment::LEFT, Alignment::TOP);
        });
    }

    private function rectangle(int $x, int $y, int $width, int $height, string $colour, bool $border = true): void
    {
        $this->image->drawRectangle(
            static function (RectangleFactory $rectangle) use ($x, $y, $width, $height, $colour, $border): void {
                $rectangle->at($x, $y)->size($width, $height)->background($colour);

                if ($border) {
                    $rectangle->border(self::INK);
                }
            }
        );
    }

    private function text(string $text, int $x, int $y, int $size, string $colour = self::INK, bool $bold = true): void
    {
        $this->image->text($text, $x, $y, function (FontFactory $font) use ($size, $colour, $bold): void {
            $font->filename($bold ? $this->fontBold : $this->font);
            $font->size($size);
            $font->color($colour);
            $font->align(Alignment::LEFT, Alignment::TOP);
        });
    }
}
