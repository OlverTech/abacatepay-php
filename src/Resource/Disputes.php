<?php

declare(strict_types=1);

namespace OlverTech\AbacatePay\Resource;

use OlverTech\AbacatePay\Enum\DisputeStatus;
use OlverTech\AbacatePay\Enum\TransactionMethod;
use OlverTech\AbacatePay\Exception\InvalidInputException;
use OlverTech\AbacatePay\Model\Dispute;
use OlverTech\AbacatePay\Model\Evidence;
use OlverTech\AbacatePay\Model\EvidenceUpload;
use OlverTech\AbacatePay\Page;
use OlverTech\AbacatePay\Request\PageQuery;

/**
 * Disputas (MED no Pix e chargeback no cartão) e envio de evidências.
 */
final readonly class Disputes extends Resource
{
    public function get(string $id): Dispute
    {
        return new Dispute($this->api->get('/disputes/get', ['id' => self::id($id)]));
    }

    /**
     * @return Page<Dispute>
     */
    public function list(
        ?PageQuery $page = null,
        ?string $id = null,
        ?DisputeStatus $status = null,
        ?TransactionMethod $paymentMethodKind = null,
    ): Page {
        return $this->api->page('/disputes/list', Dispute::class, self::filters([
            'id' => $id,
            'status' => $status,
            'paymentMethodKind' => $paymentMethodKind,
        ], $page));
    }

    /**
     * Passo 1: reserva o envio. Cada chamada conta no limite de 20 por disputa.
     *
     * @param string $contentType `image/jpeg`, `image/png` ou `application/pdf`
     * @param int $fileSize tamanho exato em bytes, até 10 MB
     */
    public function requestEvidenceUpload(
        string $disputeId,
        string $fileName,
        string $contentType,
        int $fileSize,
    ): EvidenceUpload {
        return new EvidenceUpload($this->api->post('/disputes/evidence', [
            'disputeId' => self::id($disputeId),
            'fileName' => $fileName,
            'contentType' => $contentType,
            'fileSize' => $fileSize,
        ]));
    }

    /**
     * Passo 2: sobe o arquivo para a URL reservada, sem enviar a chave da API.
     */
    public function uploadEvidence(EvidenceUpload $upload, string $contents): void
    {
        if ($upload->uploadUrl === null || $upload->contentType === null) {
            throw new InvalidInputException('A reserva veio sem `uploadUrl` ou `contentType`.');
        }

        if ($upload->fileSize !== strlen($contents)) {
            throw new InvalidInputException('O arquivo não tem o tamanho informado na reserva.');
        }

        $this->api->upload($upload->uploadUrl, $upload->contentType, $contents);
    }

    /**
     * Passo 3: confirma o envio. Pode ser repetido.
     */
    public function confirmEvidence(string $evidenceId): Evidence
    {
        $body = ['id' => self::id($evidenceId)];

        return new Evidence($this->api->post('/disputes/evidence/confirm', $body, idempotent: true));
    }

    /**
     * @return Page<Evidence>
     */
    public function listEvidence(string $disputeId, ?PageQuery $page = null): Page
    {
        $query = self::filters(['disputeId' => self::id($disputeId)], $page);

        return $this->api->page('/disputes/evidence/list', Evidence::class, $query);
    }
}
