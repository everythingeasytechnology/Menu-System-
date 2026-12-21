<?php

namespace App\Services;

use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;
use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\RoundBlockSizeMode;
use Endroid\QrCode\Writer\PngWriter;
use Endroid\QrCode\Writer\SvgWriter;
use Throwable;

class QrCodeService
{
    private const SCANNER_SIZE = 640;

    private const QR_SIZE = 512;

    public const CARD_WIDTH = 1100;

    public const CARD_HEIGHT = 1560;

    public function png(string $data): string
    {
        if (class_exists(Builder::class) && class_exists(PngWriter::class)) {
            return $this->pngWithEndroid($data);
        }

        throw new \RuntimeException('PNG QR generation is not available.');
    }

    /**
     * A QR code on a white card with a quiet margin and an optional center logo.
     */
    public function scannerPng(string $data, string $businessName = '', ?string $pointLabel = null, ?string $logoPath = null): string
    {
        $qrImage = imagecreatefromstring($this->png($data));

        if (! $qrImage) {
            throw new \RuntimeException('Unable to create QR scanner image.');
        }

        $size = self::SCANNER_SIZE;
        $canvas = imagecreatetruecolor($size, $size);
        $white = imagecolorallocate($canvas, 255, 255, 255);
        imagefilledrectangle($canvas, 0, 0, $size, $size, $white);

        $offset = (int) (($size - self::QR_SIZE) / 2);
        imagecopyresampled(
            $canvas,
            $qrImage,
            $offset,
            $offset,
            0,
            0,
            self::QR_SIZE,
            self::QR_SIZE,
            imagesx($qrImage),
            imagesy($qrImage),
        );

        if ($logoPath) {
            $logo = imagecreatefromstring(file_get_contents($logoPath));
            if (! $logo) {
                throw new \RuntimeException('Unable to read QR scanner logo.');
            }

            // Keep the center logo small relative to the high-error-correction QR matrix.
            $logoSize = 92;
            $logoOffset = (int) (($size - $logoSize) / 2);
            imagefilledrectangle($canvas, $logoOffset, $logoOffset, $logoOffset + $logoSize - 1, $logoOffset + $logoSize - 1, $white);
            imagealphablending($canvas, true);
            imagecopyresampled($canvas, $logo, $logoOffset, $logoOffset, 0, 0, $logoSize, $logoSize, imagesx($logo), imagesy($logo));
            imagedestroy($logo);
        }

        ob_start();
        imagepng($canvas);
        $png = (string) ob_get_clean();

        imagedestroy($qrImage);
        imagedestroy($canvas);

        return $png;
    }

    public function scannerCardPng(string $data, string $businessName, string $pointName): string
    {
        $qr = imagecreatefromstring($this->scannerPng($data, logoPath: public_path('images/smart-menu-logo.png')));
        $card = imagecreatetruecolor(self::CARD_WIDTH, self::CARD_HEIGHT);
        imageresolution($card, 300, 300);

        $white = imagecolorallocate($card, 255, 255, 255);
        $teal = imagecolorallocate($card, 0, 101, 104);
        $darkTeal = imagecolorallocate($card, 7, 63, 67);
        $orange = imagecolorallocate($card, 237, 121, 0);
        $font = base_path('vendor/endroid/qr-code/assets/open_sans.ttf');

        imagefill($card, 0, 0, $white);
        imagesetthickness($card, 5);
        imagerectangle($card, 8, 8, self::CARD_WIDTH - 9, self::CARD_HEIGHT - 9, $teal);
        imagefilledrectangle($card, 8, 8, self::CARD_WIDTH - 9, 24, $orange);

        $brandSize = 72;
        $smartWidth = $this->textWidth('Smart ', $font, $brandSize);
        $menuWidth = $this->textWidth('Menu', $font, $brandSize);
        $brandX = (int) ((self::CARD_WIDTH - $smartWidth - $menuWidth) / 2);
        imagettftext($card, $brandSize, 0, $brandX, 153, $darkTeal, $font, 'Smart');
        imagettftext($card, $brandSize, 0, $brandX + $smartWidth, 153, $orange, $font, 'Menu');
        imagettftext($card, $brandSize, 0, $brandX + 2, 153, $darkTeal, $font, 'Smart');
        imagettftext($card, $brandSize, 0, $brandX + $smartWidth + 2, 153, $orange, $font, 'Menu');

        $this->centeredCardText($card, 'Powered by EverythingEasy', 30, 207, $darkTeal, $font);
        $this->centeredCardText($card, $businessName, 32, 257, $darkTeal, $font);

        // The teal heading and footer match the printable Smart Menu cards.
        imagefilledrectangle($card, 112, 286, 988, 380, $teal);
        imagefilledellipse($card, 112, 333, 94, 94, $teal);
        imagefilledellipse($card, 988, 333, 94, 94, $teal);
        $this->centeredCardText($card, 'Scan to Order', 45, 352, $white, $font);

        imagerectangle($card, 155, 406, 945, 1196, $teal);
        imagecopyresized($card, $qr, 165, 416, 0, 0, 770, 770, imagesx($qr), imagesy($qr));
        $this->centeredCardText($card, 'View the menu · Place your order', 28, 1255, $darkTeal, $font);

        imagefilledrectangle($card, 62, 1308, 1038, 1498, $darkTeal);
        imagefilledrectangle($card, 62, 1308, 1038, 1320, $orange);
        $this->centeredCardText($card, $pointName, 52, 1435, $white, $font);

        ob_start();
        imagepng($card);
        $png = (string) ob_get_clean();

        imagedestroy($qr);
        imagedestroy($card);

        return $png;
    }

    private function centeredCardText(\GdImage $image, string $text, int $size, int $baseline, int $color, string $font): void
    {
        $width = $this->textWidth($text, $font, $size);
        if ($width > 900) {
            $size = max(1, (int) floor($size * 900 / $width));
            $width = $this->textWidth($text, $font, $size);
        }

        $x = (int) ((self::CARD_WIDTH - $width) / 2);
        imagettftext($image, $size, 0, $x, $baseline, $color, $font, $text);
        imagettftext($image, $size, 0, $x + 1, $baseline, $color, $font, $text);
    }

    private function textWidth(string $text, string $font, int $size): int
    {
        $bounds = imagettfbbox($size, 0, $font, $text);

        return abs($bounds[2] - $bounds[0]);
    }

    public function svg(string $data): string
    {
        if (class_exists(Builder::class)) {
            try {
                return $this->svgWithEndroid($data);
            } catch (Throwable) {
                // Fall through to Bacon QR if the installed Endroid version is incomplete.
            }
        }

        if (class_exists(Writer::class)) {
            try {
                return $this->svgWithBacon($data);
            } catch (Throwable) {
                // Return a non-crashing SVG below so scanner download never 500s.
            }
        }

        return $this->remoteQrSvg($data);
    }

    private function svgWithEndroid(string $data): string
    {
        $result = (new Builder(
            writer: new SvgWriter,
            writerOptions: [
                SvgWriter::WRITER_OPTION_EXCLUDE_XML_DECLARATION => false,
            ],
            data: $data,
            encoding: new Encoding('UTF-8'),
            errorCorrectionLevel: ErrorCorrectionLevel::High,
            size: 512,
            margin: 24,
            roundBlockSizeMode: RoundBlockSizeMode::Margin,
        ))->build();

        return $result->getString();
    }

    private function pngWithEndroid(string $data): string
    {
        $result = (new Builder(
            writer: new PngWriter,
            data: $data,
            encoding: new Encoding('UTF-8'),
            errorCorrectionLevel: ErrorCorrectionLevel::High,
            size: 512,
            margin: 24,
            roundBlockSizeMode: RoundBlockSizeMode::Margin,
        ))->build();

        return $result->getString();
    }

    private function svgWithBacon(string $data): string
    {
        $renderer = new ImageRenderer(
            new RendererStyle(512, 3),
            new SvgImageBackEnd,
        );

        $writer = new Writer($renderer);

        return $writer->writeString($data, 'UTF-8', \BaconQrCode\Common\ErrorCorrectionLevel::H());
    }

    private function remoteQrSvg(string $data): string
    {
        $escaped = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
        $qrImageUrl = htmlspecialchars(
            'https://api.qrserver.com/v1/create-qr-code/?size=512x512&margin=24&data='.rawurlencode($data),
            ENT_QUOTES,
            'UTF-8'
        );

        return <<<SVG
<?xml version="1.0" encoding="UTF-8"?>
<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="512" height="640" viewBox="0 0 512 640">
  <rect width="512" height="512" fill="#ffffff"/>
  <image x="0" y="0" width="512" height="512" href="{$qrImageUrl}" xlink:href="{$qrImageUrl}"/>
  <rect x="20" y="532" width="472" height="88" rx="16" fill="#fff7ed" stroke="#fed7aa" stroke-width="2"/>
  <text x="256" y="568" text-anchor="middle" font-family="Arial, sans-serif" font-size="22" font-weight="700" fill="#f97316">Scan to Order</text>
  <foreignObject x="46" y="582" width="420" height="30">
    <div xmlns="http://www.w3.org/1999/xhtml" style="font-family:Arial,sans-serif;font-size:12px;line-height:1.25;color:#475569;word-break:break-all;text-align:center;">{$escaped}</div>
  </foreignObject>
</svg>
SVG;
    }
}
