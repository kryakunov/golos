import React, { useEffect, useMemo, useState } from 'react';
import { getInitData, getTelegramWebApp } from '../telegram';

type MeResponse = {
  user: { id: string | null; telegram_id: string | null; name: string | null };
  stats: { speech_score: number | null; parasite_words: Array<{ word: string; count: number }> };
};

export function App() {
  const wa = useMemo(() => getTelegramWebApp(), []);
  const [me, setMe] = useState<MeResponse | null>(null);
  const [error, setError] = useState<string | null>(null);

  useEffect(() => {
    wa?.ready?.();
    wa?.expand?.();
  }, [wa]);

  useEffect(() => {
    const initData = getInitData();
    if (!initData) {
      setError('Откройте приложение внутри Telegram.');
      return;
    }

    // Backend URL: прокиньте через env/прокси в реальном деплое.
    fetch('/api/me', {
      headers: {
        'X-Telegram-Init-Data': initData,
      },
    })
      .then(async (r) => {
        if (!r.ok) throw new Error(`HTTP ${r.status}`);
        return (await r.json()) as MeResponse;
      })
      .then(setMe)
      .catch((e) => setError(String(e?.message ?? e)));
  }, []);

  if (error) {
    return (
      <div style={{ padding: 16, fontFamily: 'system-ui' }}>
        <h2 style={{ margin: 0 }}>GOLOS</h2>
        <p style={{ marginTop: 12, color: '#b00020' }}>{error}</p>
      </div>
    );
  }

  return (
    <div style={{ padding: 16, fontFamily: 'system-ui' }}>
      <h2 style={{ margin: 0 }}>GOLOS</h2>
      <p style={{ marginTop: 12, opacity: 0.8 }}>
        Dashboard (MVP): профиль и базовая статистика.
      </p>

      <div style={{ marginTop: 16, padding: 12, border: '1px solid rgba(0,0,0,0.1)', borderRadius: 12 }}>
        <div style={{ fontWeight: 600 }}>Профиль</div>
        <pre style={{ marginTop: 8, whiteSpace: 'pre-wrap' }}>{me ? JSON.stringify(me, null, 2) : 'Загрузка…'}</pre>
      </div>
    </div>
  );
}

