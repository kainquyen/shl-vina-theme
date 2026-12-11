import { copyFile, mkdir, readFile, writeFile } from "node:fs/promises";

const root = new URL("../", import.meta.url);
const destination = new URL("assets/build/", root);
await mkdir(new URL("fonts/", destination), { recursive: true });

const fonts = {
	"fraunces": [500],
	"be-vietnam-pro": [400, 600],
};
const styles = [];

for (const [family, weights] of Object.entries(fonts)) {
	const source = new URL("node_modules/@fontsource/" + family + "/", root);
	await copyFile(new URL("LICENSE", source), new URL("fonts/" + family + "-OFL.txt", destination));

	for (const weight of weights) {
		const stylesheet = await readFile(new URL(weight + ".css", source), "utf8");
		for (const subset of ["vietnamese", "latin"]) {
			const name = family + "-" + subset + "-" + weight + "-normal";
			const rule = stylesheet.split("/* " + name + " */")[1]?.split("}")[0];
			if (!rule) throw new Error("Missing font subset: " + name);

			const file = name + ".woff2";
			await copyFile(new URL("files/" + file, source), new URL("fonts/" + file, destination));
			styles.push(rule.trim().replace(/src:[^;]+;/, "src: url(./fonts/" + file + ") format('woff2');") + "}");
		}
	}
}

await writeFile(new URL("fonts.css", destination), styles.join("\n") + "\n");

const vendors = {
	"@splidejs/splide": "splide",
	"@splidejs/splide-extension-auto-scroll": "splide-auto-scroll",
	"lenis": "lenis",
	"tailwindcss": "tailwindcss",
};

await mkdir(new URL("licenses/", destination), { recursive: true });
for (const [dependency, name] of Object.entries(vendors)) {
	await copyFile(
		new URL("node_modules/" + dependency + "/LICENSE", root),
		new URL("licenses/" + name + "-MIT.txt", destination),
	);
}
