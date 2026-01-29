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

final class Version0000Date20260129110756 extends SimpleMigrationStep {
	public function __construct(
		private IDBConnection $db,
	) {
	}

	/**
	 * @param IOutput $output
	 * @param Closure $schemaClosure The `\Closure` returns a `ISchemaWrapper`
	 * @param array $options
	 * @throws Exception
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
		if (!$schema->hasTable('bookshelfs') && $schema->hasTable('bookshelfs_temp')) {
			$table = $schema->createTable('bookshelfs');
			$table->addColumn('id', Types::BIGINT, [
				'autoincrement' => true,
				'notnull' => true,
			]);
			$table->addColumn('userid', Types::STRING, [
				'notnull' => true,
				'length' => 256,
				'default' => '',
			]);
			$table->addColumn('title', Types::STRING, [
				'default' => '',
				'notnull' => true,
				'length' => 40,
			]);
			$table->addColumn('author', Types::STRING, [
				'default' => '',
				'notnull' => true,
				'length' => 16,
			]);
			$table->addColumn('position', Types::BIGINT, [
				'notnull' => true,
			]);
			$table->addColumn('cover', Types::BIGINT, [
				'notnull' => false
			]);
			$table->addColumn('file', Types::BIGINT, [
				'notnull' => false,
			]);
			$table->addColumn('colour', Types::STRING, [
				'notnull' => true,
				'length' => 256,
				'default' => 'green',
			]);
			$table->addColumn('pattern', Types::SMALLINT, [
				'notnull' => true,
				'default' => 0,
			]);
			$table->addColumn('height', Types::SMALLINT, [
				'notnull' => true,
				'default' => 260,
			]);
			$table->addColumn('width', Types::SMALLINT, [
				'notnull' => true,
				'default' => 50,
			]);
			$table->addColumn('orientation', Types::SMALLINT, [
				'notnull' => true,
				'default' => 0,
			]);
			$table->setPrimaryKey(['id']);
			$table->addIndex(['id','userid'], 'bookshelfs_id_userid');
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
		// Copy over data to new bookshelfs table
		$this->db->beginTransaction();
		try {
			$qb = $this->db->getQueryBuilder();

			// Fetch all rows
			$qb->select('*')->from('bookshelfs_temp');

			$cursor = $qb->executeQuery();
			$result = $cursor->fetchAll();

			if (sizeof($result) > 0) {
				// We have to fix the database

				foreach ($result as $r) {
					$qb2 = $this->db->getQueryBuilder();

					$cover = $r['url'];
					if ($cover === '-1') {
						$cover = null;
					}
					$file = $r['file'];
					if ((int)$file < 0) {
						$file = null;
					}

					$qb2->insert('bookshelfs')
						->values([
							'userid' => $qb2->createNamedParameter($r['userid']),
							'title' => $qb2->createNamedParameter($r['title']),
							'author' => $qb2->createNamedParameter($r['author']),
							'position' => $qb2->createNamedParameter($r['position']),
							'cover' => $qb2->createNamedParameter($cover),
							'file' => $qb2->createNamedParameter($file),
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
