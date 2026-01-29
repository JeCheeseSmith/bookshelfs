<?php

//
//  - SPDX-FileCopyrightText: 2026 Kars van Velzen
//  - SPDX-FileCopyrightText: 2025 Nextcloud GmbH and Nextcloud contributors
//  - SPDX-License-Identifier: AGPL-3.0-or-later
//

declare(strict_types=1);

namespace OCA\Bookshelfs\Db;

use JsonSerializable;
use OCP\AppFramework\Db\Entity;
use ReturnTypeWillChange;

/**
 * @psalm-suppress PropertyNotSetInConstructor Psalm can't detect that the entity::id is set
 * @method string getUserid()
 * @method void setUserid(string $userid)
 * @method string getTitle()
 * @method void setTitle(string $title)
 * @method string getAuthor()
 * @method void setAuthor(string $author)
 * @method int getPosition()
 * @method void setPosition(int $position)
 * @method int getCover()
 * @method void setCover(int $cover)
 * @method int getFile()
 * @method void setFile(int $file)
 * @method string getColour()
 * @method void setColour(string $colour)
 * @method int getPattern()
 * @method void setPattern(int $pattern)
 * @method int getHeight()
 * @method void setHeight(int $height)
 * @method int getWidth()
 * @method void setWidth(int $width)
 * @method int getOrientation()
 * @method void setOrientation(int $orientation)
 */
final class Book extends Entity implements JsonSerializable {
	protected string $userid = 'admin';
	protected string $title = '';
	protected string $author = '';
	protected int $position = 0;
	protected ?int $cover = null;
	protected ?int $file = null;
	protected string $colour = 'green';
	protected int $pattern = 0;
	protected int $height = 260;
	protected int $width = 50;
	protected int $orientation = 0;

	public function __construct() {
		$this->addType('userid', 'string');
		$this->addType('title', 'string');
		$this->addType('author', 'string');
		$this->addType('position', 'int');
		$this->addType('cover', 'int');
		$this->addType('file', 'int');
		$this->addType('colour', 'string');
		$this->addType('pattern', 'int');
		$this->addType('height', 'int');
		$this->addType('width', 'int');
		$this->addType('orientation', 'int');
	}

	#[ReturnTypeWillChange]
	#[\Override]
	public function jsonSerialize(): array {
		return [
			'id' => $this->id,
			'userid' => $this->userid,
			'title' => $this->title,
			'author' => $this->author,
			'position' => $this->position,
			'cover' => $this->cover,
			'file' => $this->file,
			'colour' => $this->colour,
			'pattern' => $this->pattern,
			'height' => $this->height,
			'width' => $this->width,
			'orientation' => $this->orientation,
		];
	}
}
