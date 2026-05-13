declare global {
  interface Window {
    Telegram?: any;
  }
}

export function getTelegramWebApp() {
  return window.Telegram?.WebApp;
}

export function getInitData(): string {
  const wa = getTelegramWebApp();
  return (wa?.initData as string) ?? '';
}

