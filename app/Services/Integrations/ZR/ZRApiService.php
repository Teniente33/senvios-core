<?php

namespace App\Services\Integrations\ZR;

/**
 * ZR Soluciones API Service
 * Maneja todas las peticiones a la API de envíos de ZR Soluciones
 */
class ZRApiService
{
    private string $apiKey;
    private string $baseUrl = 'https://envios.zrsoluciones.com/api/v1';
    private int $timeout = 30;

    public function __construct(string $apiKey)
    {
        $this->apiKey = $apiKey;
    }

    /**
     * Establecer timeout para las peticiones
     */
    public function setTimeout(int $seconds): void
    {
        $this->timeout = $seconds;
    }

    /**
     * Realizar petición HTTP genérica
     */
    private function request(string $method, string $endpoint, ?array $data = null): array
    {
        $url = $this->baseUrl . $endpoint;

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, $this->timeout);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer ' . $this->apiKey,
            'Content-Type: application/json',
            'Accept: application/json'
        ]);

        if ($method === 'POST' && $data !== null) {
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        }

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);

        if ($error) {
            return [
                'success' => false,
                'error' => 'CURL Error: ' . $error,
                'httpCode' => 0
            ];
        }

        $decodedResponse = json_decode($response, true);

        if ($httpCode >= 200 && $httpCode < 300) {
            return [
                'success' => true,
                'data' => $decodedResponse,
                'httpCode' => $httpCode
            ];
        }

        return [
            'success' => false,
            'error' => $decodedResponse['message'] ?? $decodedResponse['error'] ?? 'HTTP Error ' . $httpCode,
            'httpCode' => $httpCode,
            'rawResponse' => $decodedResponse
        ];
    }

    // ==================== COTIZACIONES ====================

    /**
     * Crear una cotización de envío
     */
    public function createQuotation(array $params): array
    {
        $required = ['origin', 'destination', 'weight', 'length', 'width', 'height'];
        foreach ($required as $field) {
            if (!isset($params[$field])) {
                return [
                    'success' => false,
                    'error' => "Campo requerido faltante: {$field}"
                ];
            }
        }

        $data = [
            'origin' => $params['origin'],
            'destination' => $params['destination'],
            'weight' => (int)$params['weight'],
            'length' => (int)$params['length'],
            'width' => (int)$params['width'],
            'height' => (int)$params['height'],
            'packageType' => $params['packageType'] ?? 'box',
            'insurePackage' => $params['insurePackage'] ?? false,
            'satCategory' => $params['satCategory'] ?? null,
            'packageValue' => $params['packageValue'] ?? null
        ];

        if ($data['insurePackage'] && empty($data['packageValue'])) {
            return [
                'success' => false,
                'error' => 'packageValue es requerido cuando insurePackage es true'
            ];
        }

        // Limpiar nulls
        $data = array_filter($data, fn($v) => $v !== null);

        return $this->request('POST', '/quotations', $data);
    }

    /**
     * Obtener la mejor cotización por proveedor
     */
    public function getBestQuotation(array $params): array
    {
        $result = $this->createQuotation($params);

        if (!$result['success'] || empty($result['data']['quotations'])) {
            return [
                'success' => false,
                'error' => 'No se encontraron cotizaciones disponibles'
            ];
        }

        $quotations = $result['data']['quotations'];

        // Encontrar la cotización más económica
        $bestQuotation = $quotations[0];
        foreach ($quotations as $quotation) {
            if ($quotation['costCents'] < $bestQuotation['costCents']) {
                $bestQuotation = $quotation;
            }
        }

        return [
            'success' => true,
            'quotation' => $bestQuotation,
            'allQuotations' => $quotations
        ];
    }

    // ==================== ENVÍOS ====================

    /**
     * Crear un envío a partir de una cotización
     */
    public function createShipment(string $quotationId, array $sender, array $recipient, array $package): array
    {
        // Validar campos requeridos del remitente
        $senderRequired = ['name', 'phone', 'country', 'state', 'city', 'neighborhood', 'street', 'number'];
        foreach ($senderRequired as $field) {
            if (!isset($sender[$field])) {
                return [
                    'success' => false,
                    'error' => "Campo requerido faltante en sender: {$field}"
                ];
            }
        }

        // Validar campos requeridos del destinatario
        foreach ($senderRequired as $field) {
            if (!isset($recipient[$field])) {
                return [
                    'success' => false,
                    'error' => "Campo requerido faltante en recipient: {$field}"
                ];
            }
        }

        // Validar campos del paquete
        if (!isset($package['description']) || !isset($package['satCategory']) || !isset($package['type'])) {
            return [
                'success' => false,
                'error' => 'Campos requeridos faltantes en package: description, satCategory, type'
            ];
        }

        $data = [
            'quotationId' => $quotationId,
            'sender' => $sender,
            'recipient' => $recipient,
            'package' => $package
        ];

        return $this->request('POST', '/shipment', $data);
    }

    /**
     * Descargar etiqueta de envío
     */
    public function downloadLabel(string $orderId): array
    {
        $url = "{$this->baseUrl}/shipment/{$orderId}/label";

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, $this->timeout);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer ' . $this->apiKey,
            'Accept: application/pdf,image/png,application/json'
        ]);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $contentType = curl_getinfo($ch, CURLINFO_CONTENT_TYPE);
        $error = curl_error($ch);
        curl_close($ch);

        if ($error) {
            return [
                'success' => false,
                'error' => 'CURL Error: ' . $error
            ];
        }

        // Verificar si es JSON (error)
        if (strpos($contentType, 'application/json') !== false) {
            $decoded = json_decode($response, true);
            return [
                'success' => false,
                'error' => $decoded['message'] ?? $decoded['error'] ?? 'Error al descargar etiqueta'
            ];
        }

        return [
            'success' => true,
            'data' => $response,
            'contentType' => $contentType,
            'httpCode' => $httpCode
        ];
    }

    // ==================== RECOLECCIONES ====================

    /**
     * Solicitar una recolección para un envío
     */
    public function requestPickup(string $orderId, string $pickupDate, int $startTimeHour, int $startTimeMinute, int $endTimeHour, int $endTimeMinute, ?string $specialInstructions = null): array
    {
        $data = [
            'orderId' => $orderId,
            'pickupDate' => $pickupDate,
            'startTimeHour' => $startTimeHour,
            'startTimeMinute' => $startTimeMinute,
            'endTimeHour' => $endTimeHour,
            'endTimeMinute' => $endTimeMinute
        ];

        if ($specialInstructions !== null) {
            $data['specialInstructions'] = $specialInstructions;
        }

        return $this->request('POST', '/pickup', $data);
    }

    /**
     * Consultar información de una recolección
     */
    public function getPickup(string $pickupId): array
    {
        return $this->request('GET', '/pickup/' . urlencode($pickupId));
    }

    // ==================== SALDO ====================

    /**
     * Consultar saldo disponible
     */
    public function getCredits(): array
    {
        return $this->request('GET', '/credits');
    }

    // ==================== RASTREO ====================

    /**
     * Rastrear un envío por número de guía
     */
    public function trackShipment(string $trackingNumber): array
    {
        return $this->request('GET', '/tracking/' . urlencode($trackingNumber));
    }

    /**
     * Obtener el último status del envío
     */
    public function getLatestStatus(string $trackingNumber): array
    {
        $result = $this->trackShipment($trackingNumber);

        if (!$result['success']) {
            return $result;
        }

        $tracking = $result['data'];
        $latestStatus = $tracking['latestStatus'] ?? null;
        $history = $tracking['history'] ?? [];

        // Mapeo de status a descripciones amigables
        $statusMap = [
            'GUIA_CREADA' => 'Guía Generada',
            'RECOLECTADO' => 'Recolectado',
            'EN_TRANSITO' => 'En Tránsito',
            'INTENTO_DE_ENTREGA' => 'Intento de Entrega',
            'EN_OCURRE' => 'En Ocurre',
            'ENTREGADO' => 'Entregado',
            'INCIDENTE' => 'Incidente',
            'RETORNADO' => 'Retornado',
            'DESCONOCIDO' => 'Estado Desconocido'
        ];

        return [
            'success' => true,
            'trackingNumber' => $tracking['trackingNumber'] ?? $trackingNumber,
            'carrier' => $tracking['carrier'] ?? 'Desconocido',
            'currentStatus' => $latestStatus['status'] ?? 'DESCONOCIDO',
            'statusDescription' => $statusMap[$latestStatus['status'] ?? ''] ?? $latestStatus['statusDescription'] ?? 'Estado desconocido',
            'lastUpdate' => $latestStatus['date'] ?? null,
            'carrierDescription' => $latestStatus['carrierDescription'] ?? null,
            'historyCount' => count($history),
            'fullHistory' => $history,
            'isDelivered' => ($latestStatus['status'] ?? '') === 'ENTREGADO'
        ];
    }

    // ==================== UTILIDADES ====================

    /**
     * Formatear precio de cents a formato legible
     */
    public static function formatPrice(int $cents, string $currency = 'MXN'): string
    {
        return '$' . number_format($cents / 100, 2) . ' ' . $currency;
    }

    /**
     * Validar código postal mexicano
     */
    public static function isValidZipCode(string $zipCode): bool
    {
        return preg_match('/^\d{5}$/', $zipCode) === 1;
    }

    /**
     * Obtener categorías SAT comunes
     */
    public static function getCommonSatCategories(): array
    {
        return [
            '53141600' => 'Ropa y textiles',
            '43211600' => 'Accesorios electrónicos',
            '52141500' => 'Electrodomésticos',
            '41112200' => 'Libros y revistas',
            '46171600' => 'Cosméticos y cuidado personal',
            '53102300' => 'Calzado',
            '44121700' => 'Juguetes',
            '56101500' => 'Alimentos procesados'
        ];
    }
}
