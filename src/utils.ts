//
//  - SPDX-FileCopyrightText: 2026 Kars van Velzen
//  - SPDX-License-Identifier: AGPL-3.0-or-later
//

import type {Book} from "./models/Book.ts";

export function getCoverStyle(book: Book) {
    const baseStyle: Record<string, string> = {
        backgroundColor: `${book.colour}`,
        height: `${book.height}px`,
        top: `${280 - book.height}px`,
    };
    if (book.cover != null) {
        baseStyle.backgroundImage = `url(/index.php/core/preview?fileId=${book.cover}&x=190&y=280)`;
    }
    return baseStyle;
}

export function getRandomHeight(min = 220, max = 290) {
    return Math.floor(Math.random() * (max - min + 1)) + min;
}

export function randomPattern() {
    return getRandomHeight(0, 3);
}
export function randomColor(): string {
    const availableColors = [
        "maroon",
        "darkgreen",
        "darkolivegreen",
        "brown",
        "saddlebrown",
        "sienna",
        "midnightblue",
    ];
    return availableColors[Math.floor(Math.random() * availableColors.length)] || "darkolivegreen";
}
