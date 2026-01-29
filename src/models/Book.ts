//
//  - SPDX-FileCopyrightText: 2026 Kars van Velzen
//  - SPDX-License-Identifier: AGPL-3.0-or-later
//

export interface Book {
    id: number
    title: string
    author: string
    position: number
    cover: number | null
    file: number | null
    colour: string
    pattern: number
    height: number
    width: number
    orientation: number
}

export function constructBook(data: any): Book {
    return {
        id: data.id,
        title: data.title,
        author: data.author,
        position: data.position,
        cover: data.cover,
        file: data.file,
        colour: data.colour,
        pattern: data.pattern,
        height: data.height,
        width: data.width,
        orientation: data.orientation,
    }
}
