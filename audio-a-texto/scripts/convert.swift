import Foundation
import AVFoundation
import AudioToolbox

let args = CommandLine.arguments
guard args.count == 3 else { fatalError("Uso: convert entrada salida.wav") }
let asset = AVURLAsset(url: URL(fileURLWithPath: args[1]))
guard let track = asset.tracks(withMediaType: .audio).first else { fatalError("No hay pista de audio") }
let reader = try AVAssetReader(asset: asset)
let settings: [String: Any] = [AVFormatIDKey: kAudioFormatLinearPCM, AVSampleRateKey: 16000, AVNumberOfChannelsKey: 1, AVLinearPCMBitDepthKey: 16, AVLinearPCMIsFloatKey: false, AVLinearPCMIsBigEndianKey: false, AVLinearPCMIsNonInterleaved: false]
let output = AVAssetReaderTrackOutput(track: track, outputSettings: settings)
guard reader.canAdd(output) else { fatalError("No se puede añadir salida") }
reader.add(output)
guard reader.startReading() else { fatalError("Lectura: \(String(describing: reader.error))") }
var pcm = Data()
while let sample = output.copyNextSampleBuffer() {
    guard let block = CMSampleBufferGetDataBuffer(sample) else { continue }
    let size = CMBlockBufferGetDataLength(block)
    var bytes = [UInt8](repeating: 0, count: size)
    guard CMBlockBufferCopyDataBytes(block, atOffset: 0, dataLength: size, destination: &bytes) == kCMBlockBufferNoErr else { fatalError("Error leyendo muestras") }
    pcm.append(contentsOf: bytes)
}
guard reader.status == .completed else { fatalError("Lectura: \(String(describing: reader.error))") }
func le<T: FixedWidthInteger>(_ n: T) -> Data { var v = n.littleEndian; return withUnsafeBytes(of: &v) { Data($0) } }
var wav = Data("RIFF".utf8); wav.append(le(UInt32(36 + pcm.count))); wav.append(Data("WAVEfmt ".utf8)); wav.append(le(UInt32(16))); wav.append(le(UInt16(1))); wav.append(le(UInt16(1))); wav.append(le(UInt32(16000))); wav.append(le(UInt32(32000))); wav.append(le(UInt16(2))); wav.append(le(UInt16(16))); wav.append(Data("data".utf8)); wav.append(le(UInt32(pcm.count))); wav.append(pcm)
try wav.write(to: URL(fileURLWithPath: args[2]))
