<?php

declare(strict_types=1);

namespace App\Services;

use App\DTOs\LinkStreamEntry;
use Closure;
use Illuminate\Support\Facades\Redis;
use RuntimeException;

/**
 * Remove do stream de pendentes todas as entradas de um slug.
 *
 * O stream não tem índice por slug, por isso a remoção percorre as entradas
 * existentes. O stream normal contém apenas o que ainda não foi confirmado, o
 * que mantém esta varredura pequena.
 */
final class LinkStreamRemover
{
    private const STREAM = 'encurtador:fila';

    private const GROUP = 'links';

    /**
     * @return int O número de entradas removidas.
     */
    public function deleteBySlug(string $slug): int
    {
        $entries = $this->run(fn () => Redis::xrange(self::STREAM, '-', '+'));

        if (! is_array($entries)) {
            return 0;
        }

        $ids = [];

        foreach ($entries as $id => $fields) {
            if (! is_string($id) || ! is_array($fields)) {
                continue;
            }

            $entry = LinkStreamEntry::fromFields($fields);

            if ($entry === null || $entry->slug !== $slug) {
                continue;
            }

            $ids[] = $id;
        }

        if ($ids === []) {
            return 0;
        }

        // XACK antes de XDEL: a entrada pode estar entregue mas ainda não
        // confirmada. Sem o XACK, o id ficaria no PEL como um pendente fantasma.
        $this->acknowledge($ids);
        $this->run(fn () => Redis::xdel(self::STREAM, $ids));

        return count($ids);
    }

    /**
     * @param  list<string>  $ids
     */
    private function acknowledge(array $ids): void
    {
        try {
            $this->run(fn () => Redis::xack(self::STREAM, self::GROUP, $ids));
        } catch (RuntimeException $e) {
            // Sem consumer group não há PEL para limpar; a entrada pode ser
            // removida só com XDEL.
            if (! str_contains($e->getMessage(), 'NOGROUP')) {
                throw $e;
            }
        }
    }

    /**
     * @param  Closure(): mixed  $command
     */
    private function run(Closure $command): mixed
    {
        $result = $command();

        if ($result !== false) {
            return $result;
        }

        $message = Redis::getLastError();

        throw new RuntimeException(
            is_string($message) && $message !== ''
                ? $message
                : 'o comando Redis devolveu false sem mensagem de erro'
        );
    }
}
