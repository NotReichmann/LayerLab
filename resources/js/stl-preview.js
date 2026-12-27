const MAX_TRIANGLES = 100_000;

export function parseStl(buffer) {
    if (buffer.byteLength < 84) {
        return parseAsciiStl(buffer);
    }

    const data = new DataView(buffer);
    const triangleCount = data.getUint32(80, true);

    if (triangleCount > 0 && triangleCount <= MAX_TRIANGLES && 84 + triangleCount * 50 === buffer.byteLength) {
        const vertices = new Float32Array(triangleCount * 9);
        let outputIndex = 0;

        for (let triangle = 0; triangle < triangleCount; triangle += 1) {
            const triangleOffset = 84 + triangle * 50 + 12;

            for (let vertex = 0; vertex < 3; vertex += 1) {
                const vertexOffset = triangleOffset + vertex * 12;
                vertices[outputIndex++] = data.getFloat32(vertexOffset, true);
                vertices[outputIndex++] = data.getFloat32(vertexOffset + 4, true);
                vertices[outputIndex++] = data.getFloat32(vertexOffset + 8, true);
            }
        }

        return normalizeVertices(vertices);
    }

    return parseAsciiStl(buffer);
}

function parseAsciiStl(buffer) {
    const contents = new TextDecoder().decode(buffer);
    const vertexPattern = /vertex\s+([-+\d.e]+)\s+([-+\d.e]+)\s+([-+\d.e]+)/gi;
    const vertices = [];
    let match;

    while ((match = vertexPattern.exec(contents)) !== null) {
        vertices.push(Number(match[1]), Number(match[2]), Number(match[3]));

        if (vertices.length / 9 > MAX_TRIANGLES) {
            throw new Error('The STL model exceeds the 100,000 triangle preview limit.');
        }
    }

    if (vertices.length === 0 || vertices.length % 9 !== 0 || vertices.some((value) => !Number.isFinite(value))) {
        throw new Error('This file does not contain a valid STL mesh.');
    }

    return normalizeVertices(new Float32Array(vertices));
}

function normalizeVertices(vertices) {
    if (vertices.length === 0 || vertices.length % 9 !== 0) {
        throw new Error('This file does not contain a valid STL mesh.');
    }

    let minX = Infinity;
    let minY = Infinity;
    let minZ = Infinity;
    let maxX = -Infinity;
    let maxY = -Infinity;
    let maxZ = -Infinity;

    for (let index = 0; index < vertices.length; index += 3) {
        const x = vertices[index];
        const y = vertices[index + 1];
        const z = vertices[index + 2];

        if (!Number.isFinite(x) || !Number.isFinite(y) || !Number.isFinite(z)) {
            throw new Error('The STL model contains invalid coordinates.');
        }

        minX = Math.min(minX, x);
        minY = Math.min(minY, y);
        minZ = Math.min(minZ, z);
        maxX = Math.max(maxX, x);
        maxY = Math.max(maxY, y);
        maxZ = Math.max(maxZ, z);
    }

    const centerX = (minX + maxX) / 2;
    const centerY = (minY + maxY) / 2;
    const centerZ = (minZ + maxZ) / 2;
    const extent = Math.max(maxX - minX, maxY - minY, maxZ - minZ);

    if (extent === 0) {
        throw new Error('The STL model has no measurable dimensions.');
    }

    const scale = 2 / extent;

    for (let index = 0; index < vertices.length; index += 3) {
        vertices[index] = (vertices[index] - centerX) * scale;
        vertices[index + 1] = (vertices[index + 1] - centerY) * scale;
        vertices[index + 2] = (vertices[index + 2] - centerZ) * scale;
    }

    return vertices;
}

export function renderStl(canvas, vertices, { rotationX, rotationY, zoom, wireframe, color }) {
    const context = canvas.getContext('2d');

    if (!context) {
        throw new Error('A 2D canvas preview is not available in this browser.');
    }

    const bounds = canvas.getBoundingClientRect();
    const pixelRatio = window.devicePixelRatio || 1;
    canvas.width = Math.max(1, Math.round(bounds.width * pixelRatio));
    canvas.height = Math.max(1, Math.round(bounds.height * pixelRatio));
    context.setTransform(pixelRatio, 0, 0, pixelRatio, 0, 0);
    context.clearRect(0, 0, bounds.width, bounds.height);

    const horizontalScale = bounds.width * 0.37 * zoom;
    const verticalScale = bounds.height * 0.37 * zoom;
    const cosineX = Math.cos(rotationX);
    const sineX = Math.sin(rotationX);
    const cosineY = Math.cos(rotationY);
    const sineY = Math.sin(rotationY);
    const projectedTriangles = [];

    for (let index = 0; index < vertices.length; index += 9) {
        const points = [];
        let depth = 0;

        for (let vertex = 0; vertex < 3; vertex += 1) {
            const offset = index + vertex * 3;
            const x = vertices[offset];
            const y = vertices[offset + 1];
            const z = vertices[offset + 2];
            const rotatedX = x * cosineY - z * sineY;
            const rotatedZ = x * sineY + z * cosineY;
            const rotatedY = y * cosineX - rotatedZ * sineX;
            const rotatedDepth = y * sineX + rotatedZ * cosineX;

            points.push({
                x: bounds.width / 2 + rotatedX * horizontalScale,
                y: bounds.height / 2 - rotatedY * verticalScale,
                z: rotatedDepth,
            });
            depth += rotatedDepth;
        }

        projectedTriangles.push({ points, depth: depth / 3 });
    }

    projectedTriangles.sort((first, second) => first.depth - second.depth);
    context.lineWidth = 0.6;

    for (const { points } of projectedTriangles) {
        const edgeA = [points[1].x - points[0].x, points[1].y - points[0].y];
        const edgeB = [points[2].x - points[0].x, points[2].y - points[0].y];
        const normalZ = edgeA[0] * edgeB[1] - edgeA[1] * edgeB[0];
        const light = 0.48 + Math.min(1, Math.abs(normalZ) / (horizontalScale * verticalScale)) * 0.52;

        context.beginPath();
        context.moveTo(points[0].x, points[0].y);
        context.lineTo(points[1].x, points[1].y);
        context.lineTo(points[2].x, points[2].y);
        context.closePath();
        context.globalAlpha = wireframe ? 1 : light;
        context.fillStyle = color;
        context.strokeStyle = wireframe ? color : '#1a1b16';
        context.fill();
        context.stroke();
    }

    context.globalAlpha = 1;
}
