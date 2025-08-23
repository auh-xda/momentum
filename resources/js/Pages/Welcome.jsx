import React from 'react'
import { Link } from '@inertiajs/react';

export default function Welcome() {
  return (
    <div className="p-8">
      <h1 className="text-2xl font-bold">🚀 Welcome to Momentum (React)</h1>
      <p className="mt-2 text-gray-600">
        Your Laravel 12 + Inertia + React stack is ready!
      </p>

      <Link href="/users">Users</Link>

    </div>
  )
}
