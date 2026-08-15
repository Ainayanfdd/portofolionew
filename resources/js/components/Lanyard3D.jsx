import React, {
    Suspense,
    useEffect,
    useMemo,
    useRef,
    useState,
} from 'react';

import * as THREE from 'three';

import {
    Canvas,
    extend,
    useFrame,
    useThree,
} from '@react-three/fiber';

import {
    RoundedBox,
    Text,
    useTexture,
} from '@react-three/drei';

import {
    BallCollider,
    CuboidCollider,
    Physics,
    RigidBody,
    useRopeJoint,
    useSphericalJoint,
} from '@react-three/rapier';

import {
    MeshLineGeometry,
    MeshLineMaterial,
} from 'meshline';

extend({
    MeshLineGeometry,
    MeshLineMaterial,
});

export default function Lanyard3D() {
    return (
        <div
            className="lanyard-stage"
            style={{
                position: 'absolute',
                inset: 0,
                width: '100%',
                height: '100%',
                overflow: 'hidden',
                pointerEvents: 'auto',
                zIndex: 0,
            }}
        >
            <Canvas
                style={{
                    width: '100%',
                    height: '100%',
                    display: 'block',
                    pointerEvents: 'auto',
                    touchAction: 'none',
                }}
                camera={{
                    position: [0, 0, 13],
                    fov: 25,
                }}
                dpr={[1, 1.5]}
                gl={{
                    alpha: true,
                    antialias: true,
                }}
                onCreated={({ gl }) => {
                    gl.setClearColor(0x000000, 0);
                    gl.outputColorSpace =
                        THREE.SRGBColorSpace;
                }}
            >
                <ambientLight intensity={2.2} />

                <directionalLight
                    position={[4, 6, 7]}
                    intensity={2.8}
                />

                <directionalLight
                    position={[-4, 2, 5]}
                    intensity={1.8}
                    color="#22d3ee"
                />

                <Suspense fallback={null}>
                    <Physics
                        interpolate
                        gravity={[0, -32, 0]}
                        timeStep={1 / 60}
                    >
                        <Band />
                    </Physics>
                </Suspense>
            </Canvas>
        </div>
    );
}

function Band({
    minSpeed = 10,
    maxSpeed = 50,
}) {
    const fixed = useRef(null);
    const jointOne = useRef(null);
    const jointTwo = useRef(null);
    const jointThree = useRef(null);
    const card = useRef(null);

    const ropeShadow = useRef(null);
    const ropeMain = useRef(null);
    const ropeHighlight = useRef(null);

    const [dragged, setDragged] =
        useState(null);

    const [hovered, setHovered] =
        useState(false);

    const dragVelocity = useRef(
        new THREE.Vector3()
    );

    const previousDragPosition = useRef(
        new THREE.Vector3()
    );

    const previousDragTime = useRef(
        performance.now()
    );

    const grabOffset = useRef(
        new THREE.Vector3()
    );

    const pendingThrow = useRef(null);

    /*
     * Waktu mulai proses kembali ke foto depan.
     */
    const settleAt = useRef(Infinity);

    const [
    frontTexture,
    backTexture,
    lanyardTexture,
] = useTexture([
    '/images/user/ppp.png',
    '/images/user/citizen-back.png',
    '/images/user/lanyard-design.png',
]);

    const { width, height } = useThree(
        (state) => state.size
    );

    const viewport = useThree(
        (state) => state.viewport
    );

    const anchorX =
    width >= 1024
        ? viewport.width * 0.2
        : 0;

    /*
     * Curve untuk tali.
     */
    const curve = useMemo(() => {
        const newCurve =
            new THREE.CatmullRomCurve3([
                new THREE.Vector3(),
                new THREE.Vector3(),
                new THREE.Vector3(),
                new THREE.Vector3(),
            ]);

        newCurve.curveType = 'chordal';

        return newCurve;
    }, []);

    /*
     * Vector untuk perhitungan drag.
     */
    const pointerWorld = useMemo(
        () => new THREE.Vector3(),
        []
    );

    const pointerDirection = useMemo(
        () => new THREE.Vector3(),
        []
    );

    const dragTarget = useMemo(
        () => new THREE.Vector3(),
        []
    );

    /*
     * Object untuk stabilisasi rotasi.
     */
    const currentQuaternion = useMemo(
        () => new THREE.Quaternion(),
        []
    );

    const inverseQuaternion = useMemo(
        () => new THREE.Quaternion(),
        []
    );

    const errorQuaternion = useMemo(
        () => new THREE.Quaternion(),
        []
    );

    const rotationAxis = useMemo(
        () => new THREE.Vector3(),
        []
    );

    const currentAngularVelocity =
        useMemo(
            () => new THREE.Vector3(),
            []
        );

    const desiredAngularVelocity =
        useMemo(
            () => new THREE.Vector3(),
            []
        );

    const nextAngularVelocity = useMemo(
        () => new THREE.Vector3(),
        []
    );

    const segmentOptions = {
        colliders: false,
        canSleep: true,
        linearDamping: 4,
        angularDamping: 4,
    };

    /*
    |--------------------------------------------------------------------------
    | Sambungan tali
    |--------------------------------------------------------------------------
    */

    useRopeJoint(
    fixed,
    jointOne,
    [
        [0, 0, 0],
        [0, 0, 0],
        0.25,
    ]
);

useRopeJoint(
    jointOne,
    jointTwo,
    [
        [0, 0, 0],
        [0, 0, 0],
        0.25,
    ]
);

useRopeJoint(
    jointTwo,
    jointThree,
    [
        [0, 0, 0],
        [0, 0, 0],
        0.25,
    ]
);

useSphericalJoint(
    jointThree,
    card,
    [
        [0, 0, 0],
        [0, 1.73, 0],
    ]
);

    /*
    |--------------------------------------------------------------------------
    | Texture
    |--------------------------------------------------------------------------
    */

    useEffect(() => {
        [frontTexture, backTexture].forEach(
            (texture) => {
                texture.colorSpace =
                    THREE.SRGBColorSpace;

                texture.anisotropy = 16;

                texture.wrapS =
                    THREE.ClampToEdgeWrapping;

                texture.wrapT =
                    THREE.ClampToEdgeWrapping;

                texture.needsUpdate = true;
            }
        );
    }, [frontTexture, backTexture]);

    /*
    |--------------------------------------------------------------------------
    | Cursor
    |--------------------------------------------------------------------------
    */

    useEffect(() => {
        if (dragged) {
            document.body.style.cursor =
                'grabbing';
        } else if (hovered) {
            document.body.style.cursor =
                'grab';
        } else {
            document.body.style.cursor =
                'default';
        }

        return () => {
            document.body.style.cursor =
                'default';
        };
    }, [dragged, hovered]);

    /*
    |--------------------------------------------------------------------------
    | Physics animation
    |--------------------------------------------------------------------------
    */

    useFrame((state, delta) => {
        /*
         * Kartu mengikuti cursor ketika ditarik.
         */
        if (dragged && card.current) {
            pointerWorld
                .set(
                    state.pointer.x,
                    state.pointer.y,
                    0.5
                )
                .unproject(state.camera);

            pointerDirection
                .copy(pointerWorld)
                .sub(state.camera.position)
                .normalize();

            const distance =
                -state.camera.position.z /
                pointerDirection.z;

            dragTarget
                .copy(state.camera.position)
                .add(
                    pointerDirection.multiplyScalar(
                        distance
                    )
                )
                .sub(dragged);

            dragTarget.z =
                THREE.MathUtils.clamp(
                    dragTarget.z,
                    -1.5,
                    1.5
                );

            [
                fixed,
                jointOne,
                jointTwo,
                jointThree,
                card,
            ].forEach((reference) => {
                reference.current?.wakeUp();
            });

            card.current.setNextKinematicTranslation({
                x: dragTarget.x,
                y: dragTarget.y,
                z: dragTarget.z,
            });

            /*
             * Mengukur kecepatan lempar.
             */
            const currentTime =
                performance.now();

            const elapsed =
                Math.max(
                    (
                        currentTime -
                        previousDragTime.current
                    ) / 1000,
                    0.016
                );

            dragVelocity.current
                .copy(dragTarget)
                .sub(
                    previousDragPosition.current
                )
                .divideScalar(elapsed);

            dragVelocity.current.clampLength(
                0,
                20
            );

            previousDragPosition.current.copy(
                dragTarget
            );

            previousDragTime.current =
                currentTime;
        }

        /*
         * Momentum ketika kartu baru dilepas.
         */
        if (
            !dragged &&
            pendingThrow.current &&
            card.current
        ) {
            const velocity =
                pendingThrow.current;

            /*
             * Semakin jauh titik yang dipegang
             * dari tengah kartu, semakin besar
             * efek putarnya.
             */
            const gripStrength =
                THREE.MathUtils.clamp(
                    0.65 +
                        Math.abs(
                            grabOffset.current.x
                        ) *
                            0.2 +
                        Math.abs(
                            grabOffset.current.y
                        ) *
                            0.12,
                    0.65,
                    1.25
                );

            const horizontalSpin =
                THREE.MathUtils.clamp(
                    -velocity.x *
                        0.55 *
                        gripStrength,
                    -13,
                    13
                );

            const verticalSpin =
                THREE.MathUtils.clamp(
                    velocity.y * 0.12,
                    -3.5,
                    3.5
                );

            const tiltSpin =
                THREE.MathUtils.clamp(
                    -velocity.x * 0.1 +
                        velocity.y *
                            grabOffset.current.x *
                            0.1,
                    -4,
                    4
                );

            card.current.wakeUp();

            card.current.setLinvel(
                {
                    x: velocity.x,
                    y: velocity.y,
                    z: velocity.z,
                },
                true
            );

            card.current.setAngvel(
                {
                    x: verticalSpin,
                    y: horizontalSpin,
                    z: tiltSpin,
                },
                true
            );

            /*
             * Biarkan card berputar bebas dahulu.
             * Setelah 1,5 detik baru perlahan
             * diarahkan kembali ke foto depan.
             */
            settleAt.current =
                performance.now() + 1500;

            pendingThrow.current = null;
        }

        if (
            !fixed.current ||
            !jointOne.current ||
            !jointTwo.current ||
            !jointThree.current ||
            !card.current
        ) {
            return;
        }

        /*
         * Menghaluskan titik tali.
         */
        [jointOne, jointTwo].forEach(
            (reference) => {
                const translation =
                    reference.current.translation();

                const currentPosition =
                    new THREE.Vector3(
                        translation.x,
                        translation.y,
                        translation.z
                    );

                if (
                    !reference.current.lerped
                ) {
                    reference.current.lerped =
                        currentPosition.clone();
                }

                const pointDistance =
                    reference.current.lerped.distanceTo(
                        currentPosition
                    );

                const speed =
                    minSpeed +
                    THREE.MathUtils.clamp(
                        pointDistance,
                        0.1,
                        1
                    ) *
                        (maxSpeed -
                            minSpeed);

                reference.current.lerped.lerp(
                    currentPosition,
                    Math.min(
                        delta * speed,
                        1
                    )
                );
            }
        );

        /*
         * Update bentuk tali.
         */
        const fixedPosition =
            fixed.current.translation();

        const jointThreePosition =
            jointThree.current.translation();

        curve.points[0].set(
            jointThreePosition.x,
            jointThreePosition.y,
            jointThreePosition.z
        );

        curve.points[1].copy(
            jointTwo.current.lerped
        );

        curve.points[2].copy(
            jointOne.current.lerped
        );

        curve.points[3].set(
            fixedPosition.x,
            fixedPosition.y,
            fixedPosition.z
        );

        const ropePoints =
            curve.getPoints(36);

        ropeShadow.current?.geometry.setPoints(
            ropePoints
        );

        ropeMain.current?.geometry.setPoints(
            ropePoints
        );

        ropeHighlight.current?.geometry.setPoints(
            ropePoints
        );

        /*
        |--------------------------------------------------------------------------
        | Stabilisasi perlahan ke foto Ainaya
        |--------------------------------------------------------------------------
        |
        | Target quaternion adalah identity:
        | x = 0, y = 0, z = 0, w = 1.
        |
        | Orientasi tersebut menampilkan bagian
        | depan kartu, yaitu ainaya.jpeg.
        |
        */

        if (
            !dragged &&
            performance.now() >
                settleAt.current
        ) {
            const rotation =
                card.current.rotation();

            const angularVelocity =
                card.current.angvel();

            currentQuaternion.set(
                rotation.x,
                rotation.y,
                rotation.z,
                rotation.w
            );

            /*
             * Error rotasi menuju identity.
             */
            inverseQuaternion
                .copy(currentQuaternion)
                .invert();

            errorQuaternion.copy(
                inverseQuaternion
            );

            /*
             * Pilih jalur rotasi terpendek.
             */
            if (errorQuaternion.w < 0) {
                errorQuaternion.set(
                    -errorQuaternion.x,
                    -errorQuaternion.y,
                    -errorQuaternion.z,
                    -errorQuaternion.w
                );
            }

            const quaternionW =
                THREE.MathUtils.clamp(
                    errorQuaternion.w,
                    -1,
                    1
                );

            let angle =
                2 *
                Math.acos(quaternionW);

            if (angle > Math.PI) {
                angle -= Math.PI * 2;
            }

            const sinHalfAngle =
                Math.sqrt(
                    Math.max(
                        1 -
                            quaternionW *
                                quaternionW,
                        0
                    )
                );

            if (sinHalfAngle > 0.001) {
                rotationAxis.set(
                    errorQuaternion.x /
                        sinHalfAngle,

                    errorQuaternion.y /
                        sinHalfAngle,

                    errorQuaternion.z /
                        sinHalfAngle
                );
            } else {
                rotationAxis.set(0, 0, 0);
            }

            currentAngularVelocity.set(
                angularVelocity.x,
                angularVelocity.y,
                angularVelocity.z
            );

            /*
             * Semakin kecil nilai ini,
             * semakin lambat kembali ke depan.
             */
            const returnStrength = 1.35;

            desiredAngularVelocity
                .copy(rotationAxis)
                .multiplyScalar(
                    angle *
                        returnStrength
                );

            /*
             * Transisi lembut menuju
             * kecepatan koreksi.
             */
            const blend =
                1 -
                Math.exp(
                    -1.55 * delta
                );

            nextAngularVelocity
                .copy(
                    currentAngularVelocity
                )
                .lerp(
                    desiredAngularVelocity,
                    blend
                );

            /*
             * Jika sudah sangat dekat ke depan,
             * perlahan matikan sisa putaran.
             */
            if (
                Math.abs(angle) < 0.06
            ) {
                nextAngularVelocity.multiplyScalar(
                    0.9
                );
            }

            card.current.setAngvel(
                {
                    x:
                        nextAngularVelocity.x,

                    y:
                        nextAngularVelocity.y,

                    z:
                        nextAngularVelocity.z,
                },
                true
            );
        }
    });

    /*
    |--------------------------------------------------------------------------
    | Pointer events
    |--------------------------------------------------------------------------
    */

    const handlePointerDown = (event) => {
        event.stopPropagation();

        if (!card.current) {
            return;
        }

        event.target.setPointerCapture(
            event.pointerId
        );

        const translation =
            card.current.translation();

        const cardPosition =
            new THREE.Vector3(
                translation.x,
                translation.y,
                translation.z
            );

        const dragOffset =
            event.point
                .clone()
                .sub(cardPosition);

        grabOffset.current.copy(
            dragOffset
        );

        setDragged(dragOffset);

        previousDragPosition.current.copy(
            cardPosition
        );

        previousDragTime.current =
            performance.now();

        dragVelocity.current.set(0, 0, 0);

        pendingThrow.current = null;

        /*
         * Matikan stabilisasi selama
         * pengguna memegang kartu.
         */
        settleAt.current = Infinity;

        card.current.wakeUp();
    };

    const handlePointerUp = (event) => {
        event.stopPropagation();

        try {
            event.target.releasePointerCapture(
                event.pointerId
            );
        } catch {
            // Pointer mungkin sudah dilepas browser.
        }

        pendingThrow.current =
            dragVelocity.current
                .clone()
                .multiplyScalar(0.68);

        setDragged(null);
    };

    /*
    |--------------------------------------------------------------------------
    | Render
    |--------------------------------------------------------------------------
    */

    return (
        <>
            <group position={[anchorX, 3.20, 0]}>
    <RigidBody
        ref={fixed}
        type="fixed"
        colliders={false}
    />

    <RigidBody
        ref={jointOne}
        position={[0, -0.46, 0]}
        {...segmentOptions}
    >
        <BallCollider args={[0.08]} />
    </RigidBody>

    <RigidBody
        ref={jointTwo}
        position={[0, -0.93, 0]}
        {...segmentOptions}
    >
        <BallCollider args={[0.08]} />
    </RigidBody>

    <RigidBody
        ref={jointThree}
        position={[0, -1.39, 0]}
        {...segmentOptions}
    >
        <BallCollider args={[0.08]} />
    </RigidBody>

    <RigidBody
        ref={card}
        position={[0, -2.25, 0]}
        rotation={[0, 0, 0.02]}
        type={
            dragged
                ? 'kinematicPosition'
                : 'dynamic'
        }
        colliders={false}
        canSleep
        linearDamping={2}
        angularDamping={0.42}
    >
        <CuboidCollider
            args={[0.95, 1.38, 0.1]}
        />

        <group
                        onPointerOver={(event) => {
                event.stopPropagation();
                setHovered(true);
            }}
            onPointerOut={(event) => {
                event.stopPropagation();
                setHovered(false);
            }}
            onPointerDown={handlePointerDown}
            onPointerUp={handlePointerUp}
            onPointerCancel={handlePointerUp}
        >
            <PhotoCard
                frontTexture={frontTexture}
                backTexture={backTexture}
            />
        </group>
    </RigidBody>
</group>

            {/* Bayangan tali */}
            <mesh
                ref={ropeShadow}
                renderOrder={1}
            >
                <meshLineGeometry />

                <meshLineMaterial
                    color="#000000"
                    transparent
                    opacity={0.95}
                    depthTest={false}
                    sizeAttenuation={1}
                    resolution={[
                        width,
                        height,
                    ]}
                    lineWidth={0.35}
                />
            </mesh>

            {/* Tali hitam */}
            <mesh
                ref={ropeMain}
                renderOrder={2}
            >
                <meshLineGeometry />

                <meshLineMaterial
                    color="#050505"
                    depthTest={false}
                    sizeAttenuation={1}
                    resolution={[
                        width,
                        height,
                    ]}
                    lineWidth={0.28}
                />
            </mesh>

            {/* Highlight tali */}
            <mesh
                ref={ropeHighlight}
                renderOrder={3}
            >
                <meshLineGeometry />

                <meshLineMaterial
                    color="#3f3f46"
                    transparent
                    opacity={0.58}
                    depthTest={false}
                    sizeAttenuation={1}
                    resolution={[
                        width,
                        height,
                    ]}
                    lineWidth={0.04}
                />
            </mesh>
        </>
    );
}

function PhotoCard({
    frontTexture,
    backTexture,
}) {
    return (
        <group>
            {/* Badan utama card - dibesarkan */}
            <RoundedBox
                args={[1.88, 2.76, 0.14]}
                radius={0.14}
                smoothness={10}
            >
                <meshPhysicalMaterial
                    color="#070707"
                    roughness={0.18}
                    metalness={0.08}
                    clearcoat={1}
                    clearcoatRoughness={0.12}
                />
            </RoundedBox>

            {/* Lapisan dalam */}
            <RoundedBox
                args={[1.73, 2.56, 0.06]}
                radius={0.1}
                smoothness={8}
                position={[0, 0, 0]}
            >
                <meshStandardMaterial
                    color="#111111"
                    roughness={0.35}
                    metalness={0}
                />
            </RoundedBox>

            {/* Foto Ainaya di depan - dibesarkan */}
            <mesh position={[0, 0, 0.096]}>
                <planeGeometry
                    args={[1.62, 2.42]}
                />

                <meshBasicMaterial
                    map={frontTexture}
                    toneMapped={false}
                    side={THREE.FrontSide}
                />
            </mesh>

            {/* Citizen di belakang */}
            <mesh
                position={[0, 0, -0.096]}
                rotation={[0, Math.PI, 0]}
            >
                <planeGeometry
                    args={[1.62, 2.42]}
                />

                <meshBasicMaterial
                    map={backTexture}
                    toneMapped={false}
                    side={THREE.FrontSide}
                />
            </mesh>

            {/* Plastik depan */}
            <mesh
                position={[0, 0, 0.103]}
            >
                <planeGeometry
                    args={[1.64, 2.44]}
                />

                <meshPhysicalMaterial
                    color="#ffffff"
                    transparent
                    opacity={0.05}
                    roughness={0.02}
                    clearcoat={1}
                    clearcoatRoughness={0.02}
                    depthWrite={false}
                    side={THREE.FrontSide}
                />
            </mesh>

            {/* Plastik belakang */}
            <mesh
                position={[0, 0, -0.103]}
                rotation={[0, Math.PI, 0]}
            >
                <planeGeometry
                    args={[1.64, 2.44]}
                />

                <meshPhysicalMaterial
                    color="#ffffff"
                    transparent
                    opacity={0.04}
                    roughness={0.02}
                    clearcoat={1}
                    clearcoatRoughness={0.02}
                    depthWrite={false}
                    side={THREE.FrontSide}
                />
            </mesh>

            {/* Slot card */}
            <RoundedBox
                args={[0.74, 0.16, 0.18]}
                radius={0.06}
                smoothness={6}
                position={[0, 1.25, 0]}
            >
                <meshPhysicalMaterial
                    color="#050505"
                    roughness={0.25}
                    metalness={0.4}
                    clearcoat={0.55}
                />
            </RoundedBox>

            {/* Klip */}
            <RoundedBox
                args={[0.24, 0.34, 0.1]}
                radius={0.05}
                smoothness={6}
                position={[0, 1.49, 0]}
            >
                <meshStandardMaterial
                    color="#6b7280"
                    roughness={0.2}
                    metalness={0.9}
                />
            </RoundedBox>

            {/* Ring */}
            <mesh position={[0, 1.73, 0]}>
                <torusGeometry
                    args={[0.18, 0.04, 20, 60]}
                />

                <meshStandardMaterial
                    color="#cbd5e1"
                    roughness={0.18}
                    metalness={0.98}
                />
            </mesh>

            {/* Label MELODY */}
            <RoundedBox
                args={[0.98, 0.24, 0.05]}
                radius={0.08}
                smoothness={6}
                position={[0, 2.03, 0]}
            >
                <meshStandardMaterial
                    color="#050505"
                    roughness={0.45}
                    metalness={0}
                />
            </RoundedBox>

            <Text
                position={[0, 2.03, 0.04]}
                fontSize={0.1}
                color="#ffffff"
                anchorX="center"
                anchorY="middle"
                letterSpacing={0.04}
            >
                MELODY
            </Text>

            <Text
                position={[0, 2.03, -0.04]}
                rotation={[0, Math.PI, 0]}
                fontSize={0.1}
                color="#ffffff"
                anchorX="center"
                anchorY="middle"
                letterSpacing={0.04}
            >
                MELODY
            </Text>
        </group>
    );
}