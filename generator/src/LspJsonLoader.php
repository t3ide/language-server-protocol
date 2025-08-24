<?php

declare(strict_types=1);

namespace T3IDE\LanguageServerProtocolGenerator;

class LspJsonLoader
{
    protected const API_URL = 'https://api.github.com/';
    protected const API_LATEST_RELEASE = self::API_URL . 'repos/%s/releases/latest';
    protected const API_TAG = self::API_URL . 'repos/%s/git/ref/tags/%s';
    protected const API_TAG_SHA = self::API_URL . 'repos/%s/git/tags/%s';
    public function __construct()
    {
        $commitTempFile = sys_get_temp_dir() . '/' . md5(GeneratorConfig::REPOSITORY);
        $commitContent = null;
        if (file_exists($commitTempFile) && filesize($commitTempFile) > 0 && filemtime($commitTempFile) > time() - 3600) {
            $commitContent = json_decode(file_get_contents($commitTempFile), true);
        }
        if (!$commitContent) {
            $latestRelease = json_decode($this->curlDownload(
                sprintf(self::API_LATEST_RELEASE, GeneratorConfig::REPOSITORY)
            ), true);
            if (!$latestRelease || !($latestRelease['tag_name'] ?? false)) {
                throw new \RuntimeException('Could not get latest release from GitHub.');
            }
            $tagInfo = json_decode($this->curlDownload(
                sprintf(self::API_TAG, GeneratorConfig::REPOSITORY, $latestRelease['tag_name'])
            ), true);
            if (!$tagInfo) {
                throw new \RuntimeException('Could not get tag info from GitHub.');
            }

            if ($tagInfo['object']['type'] !== 'commit') {
                $tagInfo = json_decode($this->curlDownload(
                    sprintf(self::API_TAG_SHA, GeneratorConfig::REPOSITORY, $tagInfo['object']['sha'])
                ), true);
                if (!$tagInfo) {
                    throw new \RuntimeException('Could not get tag info from GitHub.');
                }
            }
            $commitContent = [
                'tagName' => $latestRelease['tag_name'],
                'commit' => $tagInfo['object']['sha'],
            ];
            file_put_contents($commitTempFile, json_encode($commitContent));
        }
        if (!$commitContent) {
            throw new \RuntimeException('Could not get commit info from GitHub.');
        }
        GeneratorConfig::setCommit($commitContent['commit']);
        GeneratorConfig::setTagName($commitContent['tagName']);
    }

    /**
     * @return array<string,mixed>
     */
    public function getContents(): array
    {
        $url = sprintf(GeneratorConfig::LSP_JSON_URL, GeneratorConfig::getCommit());
        $target = sys_get_temp_dir() . sprintf('/lsp.%s.json', GeneratorConfig::getCommit());

        if (!file_exists($target) || filesize($target) < 10) {
            file_put_contents($target, $this->curlDownload($url));
        }

        return json_decode(file_get_contents($target) ?: '', true) ?: [];
    }

    /**
     * @param non-empty-string $url
     */
    private function curlDownload(string $url): string
    {
        if (!function_exists('curl_init')) {
            die('Sorry cURL is not installed!');
        }
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_REFERER, 'http://www.github.com/');
        curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/1.0');
        curl_setopt($ch, CURLOPT_HEADER, false);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);
        $output = curl_exec($ch);
        curl_close($ch);
        return is_string($output) ? $output : '';
    }
}
