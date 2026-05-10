@once('tutor-avatar-frame-rings')
    <style>
        .profile-card-tutora .profile-avatar-lg[class*="tutor-frame-"] {
            border: none;
            padding: 4px;
        }

        .profile-card-tutora .profile-avatar-lg[class*="tutor-frame-"] > .user-avatar-round {
            width: 100%;
            height: 100%;
            border-radius: 999px;
            background: #ffffff;
        }

        .profile-card-tutora .profile-avatar-lg.tutor-frame-aurora {
            background: linear-gradient(135deg, #22d3ee, #a78bfa, #2563eb, #22d3ee);
            background-size: 300% 300%;
            animation: tutor-frame-shift 8s ease infinite;
            box-shadow: 0 0 0 2px rgba(255,255,255,.9) inset, 0 12px 30px -18px rgba(99,102,241,.6);
        }

        .profile-card-tutora .profile-avatar-lg.tutor-frame-sunset {
            background: linear-gradient(145deg, #fbbf24, #f43f5e, #fbbf24);
            box-shadow: 0 0 0 2px rgba(255,255,255,.9) inset, 0 12px 30px -18px rgba(244,63,94,.6);
        }

        .profile-card-tutora .profile-avatar-lg.tutor-frame-mint {
            background: linear-gradient(160deg, #34d399, #2dd4bf, #5eead4);
            box-shadow: 0 0 0 2px rgba(255,255,255,.9) inset, 0 12px 30px -18px rgba(16,185,129,.6);
        }

        .profile-card-tutora .profile-avatar-lg.tutor-frame-royal {
            background: linear-gradient(135deg, #6366f1, #7c3aed, #c026d3);
            box-shadow: 0 0 0 2px rgba(253,224,71,.55) inset, 0 12px 34px -18px rgba(124,58,237,.65);
        }

        @keyframes tutor-frame-shift {
            0%, 100% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
        }
    </style>
@endonce
