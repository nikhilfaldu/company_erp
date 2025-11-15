"use client";
import { useEffect, useRef, useState } from "react";
import * as faceapi from "face-api.js";
import axios from "axios";

export default function TempFaceAttendanceSystem() {
    const videoRef = useRef(null);
    const canvasRef = useRef(null);
    const actionLockRef = useRef(0);

    const [isLoading, setIsLoading] = useState(true);
    const [error, setError] = useState(null);
    const [modelsLoaded, setModelsLoaded] = useState(false);
    const [apiUsers, setApiUsers] = useState([]);
    const [recognizedFace, setRecognizedFace] = useState(null);
    const [recognizedAccuracy, setRecognizedAccuracy] = useState(null);
    const [backendMessage, setBackendMessage] = useState({
        message: null,
        isSuccess: false,
    });
    const [, setUserData] = useState([]);

    const BASE_URL = import.meta.env.VITE_FACE_ATTENDANCE_API_BASE_URL;

    const stopCamera = () => {
        if (videoRef.current?.srcObject) {
            videoRef.current.srcObject.getTracks().forEach((track) => track.stop());
            videoRef.current.srcObject = null;
        }
        setRecognizedFace(null);
        setRecognizedAccuracy(null);
        setBackendMessage({ message: null, isSuccess: false });
        if (canvasRef.current) {
            const ctx = canvasRef.current.getContext("2d");
            if (ctx) {
                ctx.clearRect(0, 0, canvasRef.current.width, canvasRef.current.height);
            }
        }
    };

    const handleStartCamera = async () => {
        setError(null);
        setBackendMessage({ message: null, isSuccess: false });
        if (videoRef.current?.srcObject) {
            videoRef.current.srcObject.getTracks().forEach((track) => track.stop());
            videoRef.current.srcObject = null;
        }
        try {
            const stream = await navigator.mediaDevices.getUserMedia({
                video: { width: 640, height: 480 },
            });
            if (videoRef.current) {
                videoRef.current.srcObject = stream;
                await new Promise((resolve, reject) => {
                    if (!videoRef.current) return reject(new Error("Video ref null"));
                    videoRef.current.onloadedmetadata = () => {
                        videoRef.current?.play().then(resolve).catch(reject);
                    };
                    videoRef.current.onerror = reject;
                });
            }
        } catch (err) {
            setError(`Failed to start camera: ${err.message || "Check permissions."}`);
        }
    };

    const getLocalIP = () => {
        return new Promise((resolve, reject) => {
            const pc = new RTCPeerConnection({ iceServers: [] });
            pc.createDataChannel('');
            pc.createOffer().then(offer => pc.setLocalDescription(offer)).catch(reject);
            pc.onicecandidate = event => {
                if (!event.candidate) return;
                const match = event.candidate.candidate.match(/(\d{1,3}(\.\d{1,3}){3})/);
                if (match) {
                    resolve(match[1]);
                    pc.close();
                }
            };
            setTimeout(() => {
                reject(new Error('Timeout'));
                pc.close();
            }, 2000);
        });
    };

    const drawCanvas = (detections, faceMatcher) => {
        const canvas = canvasRef.current;
        const video = videoRef.current;
        if (!canvas || !video || detections.length === 0) {
            const ctx = canvas?.getContext("2d");
            if (ctx) {
                ctx.clearRect(0, 0, canvas.width, canvas.height);
            }
            return;
        }

        const ctx = canvas.getContext("2d");
        if (canvas.width !== video.videoWidth || canvas.height !== video.videoHeight) {
            canvas.width = video.videoWidth;
            canvas.height = video.videoHeight;
        }
        ctx.clearRect(0, 0, canvas.width, canvas.height);

        detections.forEach(detection => {
            const match = faceMatcher.findBestMatch(detection.descriptor);
            const box = detection.detection.box;
            const isRecognized = match.label !== "unknown" && match.distance < 0.4;

            ctx.lineWidth = 3;
            ctx.strokeStyle = isRecognized ? "rgb(0, 255, 0)" : "rgb(255, 0, 0)";
            ctx.fillStyle = isRecognized ? "rgba(0, 255, 0, 0.2)" : "rgba(255, 0, 0, 0.2)";
            ctx.beginPath();
            ctx.rect(box.x, box.y, box.width, box.height);
            ctx.stroke();
            ctx.fill();

            ctx.fillStyle = isRecognized ? "rgba(0, 255, 0, 0.8)" : "rgba(255, 0, 0, 0.8)";
            ctx.fillRect(box.x, box.y - 25, Math.max(box.width, 160), 25);
            ctx.fillStyle = "white";
            ctx.font = "14px Arial";
            ctx.fillText(
                isRecognized
                    ? `${match.label} (${match.distance.toFixed(2)})`
                    : "Unknown",
                box.x + 5,
                box.y - 7
            );
        });
    };

    const processAttendance = async (bestMatch) => {
        const now = Date.now();
        if (now - actionLockRef.current < 2500) return;
        if (bestMatch.distance > 0.4) return;
        actionLockRef.current = now;

        const recognizedUser = apiUsers.find(user => user.name === bestMatch.label);
        if (!recognizedUser) return;

        const currentDate = new Date().toLocaleDateString("en-CA", { timeZone: "Asia/Kolkata" });
        const timeNow = new Date().toLocaleString("en-GB", {
            timeZone: "Asia/Kolkata",
            year: "numeric", month: "2-digit", day: "2-digit",
            hour: "2-digit", minute: "2-digit", second: "2-digit", hour12: false
        }).replace(/(\d+)\/(\d+)\/(\d+), (\d+:\d+:\d+)/, "$3-$2-$1 $4");

        let data, apiEndpoint = `${BASE_URL}/api/face-attendance/store`, method = "post";
        const local_ip = await getLocalIP();

        try {
            const checkResponse = await axios.get(`${BASE_URL}/api/face-attendance/check`, {
                params: { user_id: recognizedUser.id, date: currentDate },
            });

            if (checkResponse.data.success && checkResponse.data.data) {
                data = {
                    id: checkResponse.data.data.id,
                    time_out: timeNow,
                    local_ip,
                };
                apiEndpoint = `${BASE_URL}/api/face-attendance/update`;
                method = "put";
            } else {
                data = {
                    user_id: recognizedUser.id,
                    time_in: timeNow,
                    time_out: null,
                    local_ip,
                };
            }
        } catch {
            data = {
                user_id: recognizedUser.id,
                time_in: timeNow,
                time_out: null,
                local_ip,
            };
        }


        try {
            const response = await axios({ method, url: apiEndpoint, data });
            if (response.data.success) {
                setRecognizedFace(bestMatch.label);
                setRecognizedAccuracy(1 - bestMatch.distance);
                setBackendMessage({
                    message: `${response.data.message} (Accuracy: ${((1 - bestMatch.distance) * 100).toFixed(2)}%)`,
                    isSuccess: true,
                });
                setTimeout(() => {
                    setRecognizedFace(null);
                    setRecognizedAccuracy(null);
                    setBackendMessage({ message: null, isSuccess: false });
                }, 2000);
            }
        } catch (apiErr) {
            const errorMessage = apiErr.response?.data?.message || apiErr.message;
            setBackendMessage({ message: errorMessage, isSuccess: false });
            setTimeout(() => setBackendMessage({ message: null, isSuccess: false }), 3000);
        }
    };

    useEffect(() => {
        const checkLoginAndLoad = async () => {
            try {
                const urlParams = new URLSearchParams(window.location.search);
                const token = urlParams.get("token");
                if (!token) {
                    window.location.href = `${BASE_URL}/login`;
                    return;
                }
                const res = await axios.get(`${BASE_URL}/api/validate-token`, { params: { token } });
                if (!res.data.authenticated) {
                    window.location.href = `${BASE_URL}/login`;
                    return;
                }
                setUserData(res.data.user);

                await Promise.all([
                    faceapi.nets.tinyFaceDetector.loadFromUri("/take-face-attendance/models"),
                    faceapi.nets.faceLandmark68Net.loadFromUri("/take-face-attendance/models"),
                    faceapi.nets.faceRecognitionNet.loadFromUri("/take-face-attendance/models"),
                    faceapi.nets.ssdMobilenetv1.loadFromUri("/take-face-attendance/models"),
                ]);
                setModelsLoaded(true);
                setIsLoading(false);

                const activeStaff = (res.data.allUsers || []).filter(u => u.status === "ACTIVE" && u.details?.image);
                const loadedUsers = await Promise.all(
                    activeStaff.map(async (user) => {
                        const rawPath = user.details.image || "";
                        const normalizedPath = rawPath
                            .replace(/\\/g, "/")
                            .replace(/^storage\/app\/public\//, "")
                            .replace(/^public\//, "")
                            .replace(/^storage\//, "");
                        const encodedPath = encodeURI(normalizedPath);
                        const imgUrl = `${BASE_URL}/proxy-image/${encodedPath}`;
                        try {
                            const img = await faceapi.fetchImage(imgUrl);
                            const detection = await faceapi.detectSingleFace(img).withFaceLandmarks().withFaceDescriptor();
                            if (!detection) return null;
                            return {
                                id: user.id,
                                name: `${user.first_name} ${user.last_name}`.trim(),
                                descriptors: [Array.from(detection.descriptor)],
                            };
                        } catch {
                            return null;
                        }
                    })
                );
                const validUsers = loadedUsers.filter(Boolean);
                setApiUsers(validUsers);
                await handleStartCamera();
            } catch (err) {
                setError("Failed to load staff: " + (err.message || "Unknown error"));
                setIsLoading(false);
            }
        };
        checkLoginAndLoad();
        return () => stopCamera();
    }, []);

    useEffect(() => {
        if (!modelsLoaded || apiUsers.length === 0 || !videoRef.current) return;

        const labeledDescriptors = apiUsers.map(user =>
            new faceapi.LabeledFaceDescriptors(
                user.name,
                user.descriptors.map(d => new Float32Array(d))
            )
        );
        const faceMatcher = new faceapi.FaceMatcher(labeledDescriptors, 0.4);

        let intervalId;
        const runDetection = async () => {
            if (!videoRef.current || videoRef.current.paused || videoRef.current.ended) return;

            try {
                const detections = await faceapi
                    .detectAllFaces(
                        videoRef.current,
                        new faceapi.TinyFaceDetectorOptions({ inputSize: 320, scoreThreshold: 0.5 })
                    )
                    .withFaceLandmarks()
                    .withFaceDescriptors();

                if (detections.length === 0) {
                    const canvas = canvasRef.current;
                    const ctx = canvas?.getContext("2d");
                    if (ctx && canvas) {
                        ctx.clearRect(0, 0, canvas.width, canvas.height);
                    }
                    return;
                }

                drawCanvas(detections, faceMatcher);

                if (detections.length === 0) return;

                let bestGlobalMatch = null;
                let minDistance = Infinity;

                detections.forEach(detection => {
                    const match = faceMatcher.findBestMatch(detection.descriptor);
                    if (match.label !== "unknown" && match.distance < minDistance) {
                        minDistance = match.distance;
                        bestGlobalMatch = { match, detection };
                    }
                });

                if (bestGlobalMatch && bestGlobalMatch.match.distance < 0.4) {
                    await processAttendance(bestGlobalMatch.match);
                }

            } catch (err) {
                // Silent
            }
        };

        intervalId = setInterval(runDetection, 800);

        return () => clearInterval(intervalId);
    }, [modelsLoaded, apiUsers]);

    if (error && error.includes("Failed to load")) {
        return (
            <div className="min-h-screen flex items-center justify-center bg-gradient-to-br from-gray-100 to-white p-4">
                <div className="max-w-md w-full bg-white rounded-2xl shadow-lg p-8">
                    <h1 className="text-4xl font-extrabold text-center text-orange-600 mb-6">
                        Face Attendance
                    </h1>
                    <div className="relative p-4 mb-6 text-sm bg-red-100 text-red-700 rounded-xl">
                        <span className="font-medium">Error: {error}</span>
                        <button onClick={() => setError(null)} className="absolute top-2 right-2 text-red-700 hover:text-red-900 text-xl font-bold" aria-label="Close">
                            X
                        </button>
                    </div>
                    <p className="text-center text-gray-600 font-medium">
                        Please refresh the page or check the console for details.
                    </p>
                </div>
            </div>
        );
    }

    return (
        <div className="min-h-screen flex items-center justify-center bg-gradient-to-br from-gray-100 to-white p-4">
            <div className="max-w-4xl w-full bg-white rounded-2xl shadow-lg p-8">
                <h1 className="text-4xl font-extrabold text-center text-orange-600 mb-8">
                    Face Attendance
                </h1>

                {isLoading && (
                    <div className="flex flex-col items-center justify-center p-8 bg-gray-100 rounded-xl">
                        <div className="relative h-16 w-16">
                            <div className="absolute inset-0 border-4 border-orange-500 border-t-transparent rounded-full animate-spin"></div>
                            <div className="absolute inset-2 border-2 border-orange-500/50 border-t-transparent rounded-full animate-spin-slow"></div>
                        </div>
                        <span className="mt-4 text-gray-600 text-lg font-medium">
                            Initializing Face Recognition...
                        </span>
                    </div>
                )}

                {error && (
                    <div className={`relative p-4 mb-6 text-sm rounded-xl ${error.startsWith("Success") ? "bg-green-100 text-green-700" : "bg-red-100 text-red-700"}`}>
                        <span className="font-medium">
                            {error.startsWith("Success") ? "Success:" : "Error:"} {error.replace(/^Success:|Error:/, "")}
                        </span>
                        <button onClick={() => setError(null)} className="absolute top-2 right-2 text-lg font-bold text-inherit hover:text-black" aria-label="Close">
                            ×
                        </button>
                    </div>
                )}

                <div className="bg-gray-100 p-6 rounded-xl">
                    <h2 className="text-2xl font-semibold text-center text-gray-800 mb-4">
                        Capture Attendance
                    </h2>

                    <div className="relative mx-auto aspect-square w-full max-w-[384px] rounded-full overflow-hidden border-4 border-orange-600 animate-pulse-glow shadow-md">
                        <video ref={videoRef} autoPlay muted playsInline className="w-full h-full object-cover rounded-full scale-x-[-1]" />
                        <canvas ref={canvasRef} className="absolute top-0 left-0 w-full h-full" />
                        {recognizedFace && (
                            <div className="absolute top-0 left-0 right-0 bg-gradient-to-r from-orange-500 to-orange-600 text-white p-3 text-center font-bold text-lg animate-pulse">
                                {recognizedFace} ({((recognizedAccuracy || 0) * 100).toFixed(1)}%)
                            </div>
                        )}
                    </div>

                    <div className="flex justify-center mt-6">
                        <button
                            disabled={true}
                            className="px-8 py-3 rounded-full bg-gradient-to-r from-orange-400 to-orange-500 text-white font-semibold text-lg opacity-70 cursor-not-allowed"
                        >
                            Auto Detection Active
                        </button>
                    </div>

                    {backendMessage.message && (
                        <div className={`p-4 mt-6 text-sm rounded-xl text-center ${backendMessage.isSuccess ? "bg-green-100 text-green-700" : "bg-red-100 text-red-700"}`}>
                            <span className="font-medium">
                                {backendMessage.isSuccess ? "Success:" : "Error:"} {backendMessage.message}
                            </span>
                        </div>
                    )}
                </div>
            </div>
        </div>
    );
}