<?php

declare(strict_types=1);

namespace GM\Services\InquiryService;

use GM\Framework\Database\ConnectionManager;
use GM\Shared\Helpers\BranchHelper;
use GM\Shared\Storage\ContinuityStore;

/**
 * Repository for Patient Relations Desk inquiries and callback requests.
 */
final class InquiryRepository
{
    /**
     * @param array<string, mixed> $payload
     * @return array<string, mixed>
     */
    public function saveInquiry(array $payload, string $branch = 'nagarabhavi'): array
    {
        $b = BranchHelper::normalize((string) ($payload['branch'] ?? $branch));
        $name = trim((string) ($payload['name'] ?? ''));
        $phone = preg_replace('/\D/', '', (string) ($payload['phone'] ?? '')) ?? '';
        $email = trim((string) ($payload['email'] ?? ''));
        $topic = trim((string) ($payload['topic'] ?? 'General Inquiry')) ?: 'General Inquiry';
        $message = trim((string) ($payload['message'] ?? ''));

        if (strlen($name) < 2 || strlen($phone) !== 10 || strlen($message) < 5) {
            return [
                'success' => false,
                'error' => 'Please provide your full name, a valid 10-digit phone number, and your message.',
            ];
        }

        $savedToDb = false;
        if (ConnectionManager::isDbLive($b)) {
            $created = ConnectionManager::execRaw(
                "CREATE TABLE IF NOT EXISTS website_inquiries (
                  id INT AUTO_INCREMENT PRIMARY KEY,
                  branch VARCHAR(40) NOT NULL,
                  full_name VARCHAR(150) NOT NULL,
                  phone VARCHAR(20) NOT NULL,
                  email VARCHAR(150) NULL,
                  topic VARCHAR(100) NOT NULL,
                  message TEXT NOT NULL,
                  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",
                $b
            );
            if ($created) {
                $ins = ConnectionManager::execute(
                    'INSERT INTO website_inquiries (branch, full_name, phone, email, topic, message) VALUES (?, ?, ?, ?, ?, ?)',
                    [$b, $name, $phone, $email, $topic, $message],
                    $b
                );
                $savedToDb = !empty($ins['ok']);
            }
        }

        $refNum = random_int(1000, 9999);
        $referenceId = sprintf('INQ-%s-%d', BranchHelper::compactDateIst(), $refNum);

        if (!$savedToDb) {
            ContinuityStore::mutateList(
                "inquiries_{$b}",
                static function (array $items) use ($referenceId, $b, $name, $phone, $email, $topic, $message): array {
                    $items[] = [
                        'reference_id' => $referenceId,
                        'branch' => $b,
                        'full_name' => $name,
                        'phone' => $phone,
                        'email' => $email,
                        'topic' => $topic,
                        'message' => $message,
                        'created_at' => BranchHelper::nowIst()->format(\DateTimeInterface::ATOM),
                    ];
                    return ['items' => $items, 'result' => true];
                }
            );
        }

        $label = BranchHelper::displayName($b);
        return [
            'success' => true,
            'reference_id' => $referenceId,
            'mode' => $savedToDb ? 'hms_live' : 'local_continuity',
            'message' => "Thank you. Our Patient Relations Desk at GM Hospitals ({$label}) will reach out shortly.",
        ];
    }
}

