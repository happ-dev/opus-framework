<?php

/**
 * @Project: Opus
 * @Version: 1.0
 * @Author: Tomasz Ułazowski
 * @Date:   2026-12-21 11:00:00
 * @Last Modified by:   Tomasz Ułazowski
 * @Last Modified time: 2026-12-21 11:30:00
 **/

namespace Opus\apps\demo\src\select;

use PDO;
use Opus\controller\InterfaceSelectController;
use Opus\controller\event\AsyncSelect;
use Opus\storage\db\Db;

/**
 * Demo FROM_API scenario — delegated asyncSelect controller.
 * Returns paginated, searchable payroll data via InterfaceSelectController.
 */
class DemoSelectApi implements InterfaceSelectController
{
	public function selectAction(object $config): object
	{
		$sql = "SELECT id__payroll, CONCAT(lastname, ' ', firstname) AS name FROM demo.payroll";

		if ($config->search !== false) {
			$data = Db::dbExecute([
				'prepare' => <<<SQL
				SELECT t.id__payroll, t.name, COUNT(*) OVER() AS __filtered
				FROM ({$sql}) AS t
				WHERE t.name ILIKE :search
				LIMIT :limit OFFSET :offset
				SQL,
				'params' => [':search', ':limit', ':offset'],
				':search' => '%' . $config->search . '%',
				':limit' => $config->limit,
				':offset' => $config->offset,
				'pdoTypes' => [PDO::PARAM_STR, PDO::PARAM_INT, PDO::PARAM_INT]
			]);

			$filtered = (int) ($data[0]['__filtered'] ?? 0);

			$totalResult = Db::dbExecute([
				'prepare' => "SELECT COUNT(*) AS __total FROM ({$sql}) AS t",
				'params' => [],
				'pdoTypes' => []
			]);
			$total = (int) ($totalResult[0]['__total'] ?? 0);
		} else {
			$data = Db::dbExecute([
				'prepare' => <<<SQL
				SELECT t.id__payroll, t.name, COUNT(*) OVER() AS __filtered
				FROM ({$sql}) AS t
				LIMIT :limit OFFSET :offset
				SQL,
				'params' => [':limit', ':offset'],
				':limit' => $config->limit,
				':offset' => $config->offset,
				'pdoTypes' => [PDO::PARAM_INT, PDO::PARAM_INT]
			]);

			$filtered = (int) ($data[0]['__filtered'] ?? 0);
			$total = $filtered;
		}

		return (object) [
			'scenario' => AsyncSelect::FROM_API,
			'total' => $total,
			'filtered' => $filtered,
			'limit' => $config->limit,
			'offset' => $config->offset,
			'data' => array_map(fn($row) => ['value' => $row['id__payroll'], 'text' => $row['name']], $data)
		];
	}
}
