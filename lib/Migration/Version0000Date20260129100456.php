<?php

//
//  - SPDX-FileCopyrightText: 2026 Kars van Velzen
//  - SPDX-FileCopyrightText: 2025 Nextcloud GmbH and Nextcloud contributors
//  - SPDX-License-Identifier: AGPL-3.0-or-later
//

declare(strict_types=1);

namespace OCA\Bookshelfs\Migration;

use Closure;
use OCP\DB\Exception;
use OCP\DB\ISchemaWrapper;
use OCP\DB\Types;
use OCP\IDBConnection;
use OCP\Migration\IOutput;
use OCP\Migration\SimpleMigrationStep;

final class Version0000Date20260129100456 extends SimpleMigrationStep {
	public function __construct(
		private IDBConnection $db,
	) {
	}

	/**
	 * @param IOutput $output
	 * @param Closure $schemaClosure The `\Closure` returns a `ISchemaWrapper`
	 * @param array $options
	 */
	#[\Override]
	public function preSchemaChange(IOutput $output, Closure $schemaClosure, array $options): void {
	}

	/**
	 * @param IOutput $output
	 * @param Closure $schemaClosure The `\Closure` returns a `ISchemaWrapper`
	 * @param array $options
	 * @return null|ISchemaWrapper
	 */
	#[\Override]
	public function changeSchema(IOutput $output, Closure $schemaClosure, array $options): ?ISchemaWrapper {
		/** @var ISchemaWrapper $schema */
		$schema = $schemaClosure();
		if (!$schema->hasTable('bookshelfs_temp')) {
			$table = $schema->createTable('bookshelfs_temp');
			$table->addColumn('id', Types::BIGINT, [
				'autoincrement' => true,
				'notnull' => true,
			]);
			$table->addColumn('userid', Types::STRING, [
				'notnull' => true,
				'length' => 64,
			]);
			$table->addColumn('title', Types::STRING, [
				'notnull' => true,
				'length' => 36,
			]);
			$table->addColumn('author', Types::STRING, [
				'notnull' => true,
				'length' => 4,
			]);
			$table->addColumn('position', Types::BIGINT, [
				'notnull' => true,
			]);
			$table->addColumn('url', Types::TEXT, [
				'notnull' => true,
			]);
			$table->addColumn('file', Types::BIGINT, [
				'notnull' => true,
			]);
			$table->addColumn('colour', Types::STRING, [
				'notnull' => true,
				'length' => 64,
			]);
			$table->addColumn('pattern', Types::SMALLINT, [
				'notnull' => true,
			]);
			$table->addColumn('height', Types::SMALLINT, [
				'notnull' => true,
			]);
			$table->setPrimaryKey(['id']);
		}
		return $schema;
	}

	/**
	 * @param IOutput $output
	 * @param Closure $schemaClosure The `\Closure` returns a `ISchemaWrapper`
	 * @param array $options
	 * @throws Exception
	 */
	#[\Override]
	public function postSchemaChange(IOutput $output, Closure $schemaClosure, array $options): void {
		// Copy over data to temp table
		$this->db->beginTransaction();
		try {
			$qb = $this->db->getQueryBuilder();

			// Fetch all rows
			$qb->select('*')->from('bookshelfs');

			$cursor = $qb->executeQuery();
			$result = $cursor->fetchAll();

			if (sizeof($result) > 0) {
				// We have to fix the database

				foreach ($result as $r) {
					$qb2 = $this->db->getQueryBuilder();
					$qb2->insert('bookshelfs_temp')
						->values([
							'id' => $qb2->createNamedParameter($r['id']),
							'userid' => $qb2->createNamedParameter($r['userid']),
							'title' => $qb2->createNamedParameter($r['title']),
							'author' => $qb2->createNamedParameter($r['author']),
							'position' => $qb2->createNamedParameter($r['position']),
							'url' => $qb2->createNamedParameter($r['url']),
							'file' => $qb2->createNamedParameter($r['file']),
							'colour' => $qb2->createNamedParameter($r['colour']),
							'pattern' => $qb2->createNamedParameter($r['pattern']),
							'height' => $qb2->createNamedParameter($r['height']),
						]);
					$qb2->executeStatement();
				}
			}
			// Finish the transaction
			$this->db->commit();
		} catch (\Exception $e) {
			// Abort the transaction
			$this->db->rollBack();
			throw $e;
		}
	}
}
