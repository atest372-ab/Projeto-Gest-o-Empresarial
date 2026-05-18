import { type ClassValue, clsx } from 'clsx'
import { twMerge } from 'tailwind-merge'

export function cn(...inputs: ClassValue[]) {
  return twMerge(clsx(inputs))
}

export function toUrl(path: string) {
  return path.startsWith('http') ? path : `${window.location.origin}/${path.replace(/^\//, '')}`;
}