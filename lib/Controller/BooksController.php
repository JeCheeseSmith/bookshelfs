<?php

//
//  - SPDX-FileCopyrightText: 2026 Kars van Velzen
//  - SPDX-FileCopyrightText: 2025 Nextcloud GmbH and Nextcloud contributors
//  - SPDX-License-Identifier: AGPL-3.0-or-later
//

declare(strict_types=1);

namespace OCA\Bookshelfs\Controller;

use OCA\Bookshelfs\Db\BookMapper;
use OCA\Bookshelfs\ResponseDefinitions;
use OCP\AppFramework\Http;
use OCP\AppFramework\Http\Attribute\ApiRoute;
use OCP\AppFramework\Http\Attribute\NoAdminRequired;
use OCP\AppFramework\Http\DataResponse;
use OCP\AppFramework\OCSController;
use OCP\IRequest;
use Throwable;

/**
 * @psalm-import-type BookshelfsBook from ResponseDefinitions
 */
final class BooksController extends OCSController {
	public function __construct(
		string $appName,
		IRequest $request,
		private readonly BookMapper $bookMapper,
		private readonly string $userId,
	) {
		parent::__construct($appName, $request);
	}

	/**
	 * Return a list of all books of the current user
	 *
	 * @return DataResponse<Http::STATUS_OK, list<BookshelfsBook> , array{}> | DataResponse<Http::STATUS_BAD_REQUEST, list<string> , array{}>
	 *
	 * @response 200: All user books returned successfully
	 * @response 400: Bad request
	 */
	#[NoAdminRequired]
	#[ApiRoute(
		verb: 'GET',
		url: '/api/v1/books',
	)]
	public function getUserBooks(): DataResponse {
		try {
			return new DataResponse($this->bookMapper->getBooksOfUser($this->userId));
		} catch (Throwable $e) {
			return new DataResponse(['error' => $e->getMessage()], Http::STATUS_BAD_REQUEST);
		}
	}

	/**
	 * Create a new book for the current user
	 *
	 * @param string $title Title of the book
	 * @param string $author Author of the book
	 * @param int $position Position of the book in the shelf (array index)
	 * @param int $cover File ID of the book cover image
	 * @param int $file File ID of the (e-)book file
	 * @param string $colour Color of the book
	 * @param int $pattern Pattern of the book
	 * @param int $height Height of the book
	 * @param int $width Width of the book
	 * @param int $orientation Orientation of the book (e.g. Showing front or spine)
	 *
	 * @return DataResponse<Http::STATUS_OK, BookshelfsBook , array{}> | DataResponse<Http::STATUS_BAD_REQUEST, list<string>, array{}>
	 *
	 * @response 200: Created and returned the book successfully
	 * @response 400: Bad request
	 */
	#[NoAdminRequired]
	#[ApiRoute(verb: 'POST', url: '/api/v1/books')]
	public function addUserBook(string $title, string $author, int $position, int $cover, int $file, string $colour, int $pattern, int $height, int $width, int $orientation): DataResponse {
		try {
			/** @var BookshelfsBook $book */
			$book = $this->bookMapper->createBook($this->userId, $title, $author, $position, $colour, $pattern, $height, $width, $orientation, $cover, $file);
			return new DataResponse($book);
		} catch (Throwable $e) {
			/** @var list<string> $error */
			$error = ['error' => $e->getMessage()];
			return new DataResponse($error, Http::STATUS_BAD_REQUEST);
		}
	}

	/**
	 * Update the parameters of an existing book (id) of the current user
	 *
	 * @param int $id Identifier of the book to edit
	 * @param string|null $title New title of the book
	 * @param string|null $author New author of the book
	 * @param int|null $position New position of the book in the shelf (array index)
	 * @param int|null $cover New image (file ID) for the book cover image
	 * @param int|null $file New e-book (file ID) for the book
	 * @param string|null $colour New color of the book
	 * @param int|null $pattern New pattern of the book
	 * @param int|null $height New height of the book
	 * @param int|null $width New width of the book
	 * @param int|null $orientation New orientation of the book (e.g. Showing front or spine)
	 *
	 * @return DataResponse<Http::STATUS_OK, BookshelfsBook, array{}> | DataResponse<Http::STATUS_BAD_REQUEST, list<string>, array{}>
	 *
	 * @response 200: Updated and returned the updated book successfully
	 * @response 400: Bad request
	 */
	#[NoAdminRequired]
	#[ApiRoute(verb: 'PUT', url: '/api/v1/books/{id}')]
	public function editUserBook(int $id, ?string $title = null, ?string $author = null, ?int $position = null, ?int $cover = null, ?int $file = null, ?string $colour = null, ?int $pattern = null, ?int $height = null, ?int $width = null, ?int $orientation = null): DataResponse {
		try {
			/** @var BookshelfsBook $book */
			$book = $this->bookMapper->updateBook($id, $this->userId, $title, $author, $position, $cover, $file, $colour, $pattern, $height, $width, $orientation);
			return new DataResponse($book);
		} catch (Throwable $e) {
			/** @var list<string> $error */
			$error = ['error' => $e->getMessage()];
			return new DataResponse($error, Http::STATUS_BAD_REQUEST);
		}
	}

	/**
	 * Delete an existing book (id) of the current user
	 *
	 * @param int $id Identifier of the book to delete
	 *
	 * @return DataResponse<Http::STATUS_OK, BookshelfsBook, array{}> | DataResponse<Http::STATUS_BAD_REQUEST, list<string>, array{}>
	 *
	 * @response 200: Deleted and returned the deleted book successfully
	 * @response 400: Bad request
	 */
	#[NoAdminRequired]
	#[ApiRoute(verb: 'DELETE', url: '/api/v1/books/{id}')]
	public function deleteUserBook(int $id): DataResponse {
		try {
			/** @var BookshelfsBook $book */
			$book = $this->bookMapper->deleteBook($id, $this->userId);
			return new DataResponse($book);
		} catch (Throwable $e) {
			/** @var list<string> $error */
			$error = ['error' => $e->getMessage()];
			return new DataResponse($error, Http::STATUS_BAD_REQUEST);
		}
	}
}
