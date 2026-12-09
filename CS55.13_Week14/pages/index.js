import Head from 'next/head';
import Layout, { siteTitle } from '../components/layout';
import utilStyles from '../styles/utils.module.scss';
import Link from 'next/link';

import { getSortedList } from '../lib/data';

export async function getStaticProps() {
  const allPostsData = await getSortedList();
  return {
    props: {
      allPostsData,
    },
  };
}

export default function Home({ allPostsData }) {
  return (
    <Layout home>
      <Head>
        <title>{siteTitle}</title>
      </Head>
      <section className={utilStyles.headingMd}>
        <p>
          A catalog of free and open source software, loaded from a custom
          WordPress REST endpoint via got.
        </p>
      </section>
      <section className={`${utilStyles.headingMd} ${utilStyles.padding1px}`}>
        <h2 className={utilStyles.headingLg}>FOSS Apps</h2>
        <ul className={utilStyles.list}>
          {allPostsData.map(({ id, title, version, language, license, logo }) => (
            <li className={utilStyles.listItem} key={id}>
              <div className={utilStyles.appRow}>
                {logo ? (
                  <img
                    className={utilStyles.appThumb}
                    src={logo}
                    alt=""
                    width={40}
                    height={40}
                  />
                ) : null}
                <div className={utilStyles.appRowText}>
                  <Link href={`/${id}`}>{title}</Link>
                  <br />
                  <small className={utilStyles.lightText}>
                    {version} · {language} · {license}
                  </small>
                </div>
              </div>
            </li>
          ))}
        </ul>
      </section>
    </Layout>
  );
}
