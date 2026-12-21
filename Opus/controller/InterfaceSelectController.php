<?php

/**
 * @Project: opus-skeleton
 * @Version: v1.0.0
 * @Author: Tomasz Ułazowski
 * @Date:   2026-12-21 09:58:55
 * @Last Modified by:   Tomasz Ułazowski
 * @Last Modified time: 2026-12-21 09:59:27
 **/

namespace Opus\controller;

/**
 * Contract for asyncSelect FROM_API scenario.
 *
 * Implementations provide paginated, searchable data for OpusSelect.
 * Called by AsyncSelect when config has 'file' + 'class' keys.
 *
 * @method object selectAction(object $config)
 * @param object $config {
 *     app:    string  — application name,
 *     event:  string  — asyncSelect event name,
 *     limit:  int     — page size (default 20),
 *     offset: int     — current offset (default 0),
 *     search: string|false — search term or false
 * }
 * @return object {
 *     scenario: string   — AsyncSelect::FROM_API ('0000'),
 *     total:    int       — total row count (unfiltered),
 *     filtered: int       — row count after search filter,
 *     limit:    int       — page size,
 *     offset:   int       — current offset,
 *     data:     array     — [{value: mixed, text: string}, ...]
 * }
 */
interface InterfaceSelectController
{
	public function selectAction(object $config): object;
}
