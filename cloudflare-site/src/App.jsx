import Lanyard3D from './components/Lanyard3D'

export default function App() {
  return (
    <main className="relative min-h-screen overflow-hidden bg-slate-950">
      <div className="absolute inset-0">
        <Lanyard3D />
      </div>
    </main>
  )
}